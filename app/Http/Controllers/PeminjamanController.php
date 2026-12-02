<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\EksemplarBuku;
use Illuminate\Support\Facades\DB;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\TahunAjaran;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogHelper;

class PeminjamanController extends Controller
{
    // Mencari anggota berdasarkan barcode
    public function cariAnggota(Request $request)
    {
        $request->validate([
            'barcode' => 'required'
        ]);

        $anggota = Siswa::with('kelasData')
            ->where('barcode', $request->barcode)
            ->first();

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.'
            ], 404);
        }

        if ($anggota->status_anggota !== 'aktif') {
            return response()->json([
                'success' => false,
                'message' => 'Status anggota tidak aktif.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Anggota berhasil ditemukan.',
            'data' => [
                'id' => $anggota->id,
                'nisn' => $anggota->nisn,
                'nama' => $anggota->nama,
                'kelas' => $anggota->kelasData->nama_kelas ?? '-',
                'barcode' => $anggota->barcode
            ]
        ]);
    }

    // Mencari buku berdasarkan barcode eksemplar
public function cariBuku(Request $request)
{
    $request->validate([
        'barcode' => 'required',
        'siswa_id' => 'required|exists:siswa,id'
    ]);

    // Mencari anggota yang sedang melakukan peminjaman
    $anggota = Siswa::with('kelasData')
        ->find($request->siswa_id);

    if (!$anggota || $anggota->status_anggota !== 'aktif') {
        return response()->json([
            'success' => false,
            'message' => 'Anggota tidak aktif atau tidak ditemukan.'
        ], 422);
    }

    // Mencari buku berdasarkan barcode
    $eksemplar = EksemplarBuku::with('buku')
        ->where('barcode', $request->barcode)
        ->first();

    if (!$eksemplar) {
        return response()->json([
            'success' => false,
            'message' => 'Buku tidak ditemukan.'
        ], 404);
    }

    // Memastikan buku tersedia
    if ($eksemplar->status !== 'tersedia') {
        return response()->json([
            'success' => false,
            'message' => 'Buku sedang tidak tersedia.'
        ], 422);
    }

    // Validasi tingkat buku paket dengan tingkat anggota
    if ($eksemplar->buku->jenis_peminjaman === 'paket') {

        $tingkatAnggota = $anggota->kelasData->tingkat ?? null;
        $tingkatBuku = $eksemplar->buku->tingkat;

        if ($tingkatAnggota != $tingkatBuku) {
            return response()->json([
                'success' => false,
                'message' => 'Buku paket ini untuk kelas ' . $tingkatBuku .
                    ', sedangkan anggota yang dipilih kelas ' . $tingkatAnggota .
                    '. Buku tidak dapat dimasukkan ke daftar peminjaman.'
            ], 422);
        }
    }

    return response()->json([
        'success' => true,
        'message' => 'Buku berhasil ditemukan.',
        'data' => [
            'id' => $eksemplar->id,
            'barcode' => $eksemplar->barcode,
            'judul_buku' => $eksemplar->buku->judul_buku,
            'penulis' => $eksemplar->buku->penulis,
            'jenis_peminjaman' => $eksemplar->buku->jenis_peminjaman,
            'tingkat' => $eksemplar->buku->tingkat,
        ]
    ]);
}

    // Menampilkan halaman transaksi peminjaman
    public function index()
    {
        return view('peminjaman.index');
    }


    public function riwayat()
    {
        $query = Peminjaman::with([
            'siswa.kelasData',
            'user',
            'detailPeminjaman.eksemplarBuku.buku'
        ]);

        // Filter berdasarkan tingkat
        if (request()->filled('tingkat')) {
            $query->whereHas('siswa.kelasData', function ($q) {
                $q->where('tingkat', request('tingkat'));
            });
        }

        // Filter berdasarkan kelas
        if (request()->filled('kelas')) {
            $query->whereHas('siswa.kelasData', function ($q) {
                $q->where('nama_kelas', request('kelas'));
            });
        }

        $peminjaman = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $kelas = \App\Models\Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('peminjaman.riwayat', compact(
            'peminjaman',
            'kelas'
        ));
    }



    // Menyimpan transaksi peminjaman
    public function simpan(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'buku' => 'required|array|min:1',
            'buku.*' => 'required|exists:eksemplar_buku,id|distinct',
        ]);

        try {
            DB::transaction(function () use ($request) {

                // Mencari anggota
                $anggota = Siswa::findOrFail($request->siswa_id);

                if ($anggota->status_anggota !== 'aktif') {
                    throw ValidationException::withMessages([
                        'siswa_id' => 'Status anggota tidak aktif.',
                    ]);
                }

                // Mencari tahun ajaran aktif
                $tahunAjaran = TahunAjaran::where('status', 'aktif')
                    ->first();

                // Mengambil buku yang dipilih
                $eksemplar = EksemplarBuku::with('buku')
                    ->whereIn('id', $request->buku)
                    ->lockForUpdate()
                    ->get();

                if ($eksemplar->count() !== count($request->buku)) {
                    throw ValidationException::withMessages([
                        'buku' => 'Ada buku yang tidak ditemukan.',
                    ]);
                }

                // Memastikan semua buku tersedia
                foreach ($eksemplar as $item) {
                    if ($item->status !== 'tersedia') {
                        throw ValidationException::withMessages([
                            'buku' => 'Buku ' . $item->barcode . ' tidak tersedia.',
                        ]);
                    }

                    // Validasi buku paket
                    if ($item->buku->jenis_peminjaman === 'paket') {

                        if (!$tahunAjaran) {
                            throw ValidationException::withMessages([
                                'buku' => 'Belum ada tahun ajaran aktif.',
                            ]);
                        }

                        $tingkatAnggota = $anggota->kelasData->tingkat ?? null;

                        if ($tingkatAnggota != $item->buku->tingkat) {
                            throw ValidationException::withMessages([
                                'buku' => 'Tingkat buku paket tidak sesuai dengan kelas anggota.',
                            ]);
                        }
                    }
                }

                // Mencatat aktivitas peminjaman
                LogHelper::record(
                    'Peminjaman buku atas nama ' . $anggota->nama
                );

                // Membuat transaksi peminjaman
                $peminjaman = Peminjaman::create([
                    'siswa_id' => $anggota->id,
                    'user_id' => Auth::id(),
                    'tanggal_peminjaman' => now()->toDateString(),
                ]);

                // Menyimpan detail buku
                foreach ($eksemplar as $item) {

                    $jenis = $item->buku->jenis_peminjaman;

                    if ($jenis === 'paket') {
                        $tanggalJatuhTempo = $tahunAjaran->tanggal_selesai;
                        $tahunAjaranId = $tahunAjaran->id;
                    } else {
                        $tanggalJatuhTempo = now()->addDays(7)->toDateString();
                        $tahunAjaranId = null;
                    }

                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'eksemplar_buku_id' => $item->id,
                        'tahun_ajaran_id' => $tahunAjaranId,
                        'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                        'status' => 'dipinjam',
                    ]);

                    // Mengubah status buku
                    EksemplarBuku::where('id', $item->id)->update([
                        'status' => 'dipinjam',
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Transaksi peminjaman berhasil disimpan.',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first(),
            ], 422);
        }
    }
}
