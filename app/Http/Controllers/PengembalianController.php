<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\DetailPeminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengembalian;
use App\Models\DetailPengembalian;
use App\Models\EksemplarBuku;
use Illuminate\Validation\ValidationException;
use App\Helpers\LogHelper;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    // Mencari anggota berdasarkan barcode
    public function cariAnggota(Request $request)
    {
        $request->validate([
            'barcode' => 'required'
        ]);

        $anggota = Siswa::where('barcode', $request->barcode)
            ->where('status_anggota', 'aktif')
            ->first();

        if (!$anggota) {
            return response()->json([
                'success' => false,
                'message' => 'Anggota tidak ditemukan atau tidak aktif.'
            ], 404);
        }

        // Mengambil buku yang masih dipinjam oleh anggota
        $detailPeminjaman = DetailPeminjaman::with([
            'peminjaman',
            'eksemplarBuku.buku'
        ])
            ->whereHas('peminjaman', function ($query) use ($anggota) {
                $query->where('siswa_id', $anggota->id);
            })
            ->where('status', 'dipinjam')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Anggota ditemukan.',
            'data' => [
                'id' => $anggota->id,
                'nisn' => $anggota->nisn,
                'nama' => $anggota->nama,
                'kelas' => $anggota->kelasData->nama_kelas ?? '-',
            ],
            'buku' => $detailPeminjaman->map(function ($item) {
                return [
                    'id' => $item->id,
                    'barcode' => $item->eksemplarBuku->barcode,
                    'judul_buku' => $item->eksemplarBuku->buku->judul_buku,
                    'tanggal_jatuh_tempo' => $item->tanggal_jatuh_tempo,
                    'status' => $item->status,
                ];
            })
        ]);
    }

    // Mencari buku berdasarkan barcode eksemplar
    public function cariBuku(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'barcode' => 'required'
        ]);

        // Cari eksemplar berdasarkan barcode yang masih dipinjam
        $detail = DetailPeminjaman::with([
            'peminjaman.siswa.kelasData',
            'eksemplarBuku.buku'
        ])
            ->where('status', 'dipinjam')
            ->whereHas('eksemplarBuku', function ($query) use ($request) {
                $query->where('barcode', $request->barcode);
            })
            ->first();

        // Barcode tidak ditemukan dalam peminjaman aktif
        if (!$detail) {
            return response()->json([
                'success' => false,
                'message' => 'Eksemplar ini tidak sedang dipinjam atau sudah dikembalikan.'
            ], 404);
        }

        $peminjam = $detail->peminjaman->siswa;

        // Cek apakah eksemplar dipinjam oleh anggota lain
        if ($peminjam->id != $request->siswa_id) {
            return response()->json([
                'success' => false,
                'message' => "EKSEMPLAR DIPINJAM ANGGOTA LAIN!\n\n"
                    . "Barcode: " . $detail->eksemplarBuku->barcode . "\n"
                    . "Judul Buku: " . $detail->eksemplarBuku->buku->judul_buku . "\n\n"
                    . "Peminjam saat ini:\n"
                    . "Nama: " . $peminjam->nama . "\n"
                    . "NISN: " . $peminjam->nisn . "\n"
                    . "Kelas: " . ($peminjam->kelasData->nama_kelas ?? '-') . "\n\n"
                    . "Buku ini bukan eksemplar yang dipinjam oleh anggota yang sedang diproses."
            ], 422);
        }

        // Eksemplar memang dipinjam oleh anggota yang sedang diproses
        return response()->json([
            'success' => true,
            'message' => 'Eksemplar sesuai dengan peminjaman anggota.',
            'data' => [
                'id' => $detail->id,
                'barcode' => $detail->eksemplarBuku->barcode,
                'judul_buku' => $detail->eksemplarBuku->buku->judul_buku,
                'tanggal_jatuh_tempo' => $detail->tanggal_jatuh_tempo,
            ]
        ]);
    }
    public function simpan(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'buku' => 'required|array|min:1',
            'buku.*.id' => 'required|exists:detail_peminjaman,id|distinct',
            'buku.*.status_pengembalian' => 'required|in:sesuai,hilang',
        ]);

        try {
            DB::transaction(function () use ($request) {

                $anggota = Siswa::findOrFail($request->siswa_id);

                $daftarBuku = collect($request->buku);
                $idsBuku = $daftarBuku->pluck('id')->all();
                $statusBuku = $daftarBuku->keyBy('id');

                $detailPeminjaman = DetailPeminjaman::with('eksemplarBuku')
                    ->whereIn('id', $idsBuku)
                    ->whereHas('peminjaman', function ($query) use ($anggota) {
                        $query->where('siswa_id', $anggota->id);
                    })
                    ->where('status', 'dipinjam')
                    ->lockForUpdate()
                    ->get();

                if ($detailPeminjaman->count() !== count($idsBuku)) {
                    throw ValidationException::withMessages([
                        'buku' => 'Ada buku yang tidak valid atau sudah dikembalikan.',
                    ]);
                }

                // Mengelompokkan buku berdasarkan transaksi peminjaman
                $kelompokBuku = $detailPeminjaman->groupBy('peminjaman_id');

                foreach ($kelompokBuku as $peminjamanId => $daftarItem) {

                    // Membuat transaksi pengembalian
                    $pengembalian = Pengembalian::create([
                        'peminjaman_id' => $peminjamanId,
                        'user_id' => Auth::id(),
                        'tanggal_pengembalian' => now()->toDateString(),
                    ]);

                    foreach ($daftarItem as $item) {

                        $kondisi = $statusBuku[$item->id]['status_pengembalian'];

                        // Menghitung denda khusus buku umum
                        $isBukuUmum = $item->eksemplarBuku->buku->jenis_peminjaman === 'umum';

                        $tanggalJatuhTempo = Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay();
                        $tanggalPengembalian = now()->startOfDay();

                        $hariTerlambat = 0;

                        if ($tanggalPengembalian->gt($tanggalJatuhTempo)) {
                            $hariTerlambat = (int) $tanggalJatuhTempo->diffInDays($tanggalPengembalian);
                        }

                        // Denda hanya untuk buku umum dengan kondisi sesuai
                        $denda = ($kondisi === 'sesuai' && $isBukuUmum)
                            ? $hariTerlambat * 2000
                            : 0;

                        // Menyimpan detail pengembalian
                        DetailPengembalian::create([
                            'pengembalian_id' => $pengembalian->id,
                            'detail_peminjaman_id' => $item->id,
                            'status_pengembalian' => $kondisi,
                            'denda' => $denda,

                            // Status pembayaran denda
                            'status_denda' => $denda > 0 ? 'belum_lunas' : 'tidak_ada',
                        ]);

                        // Memperbarui status detail peminjaman
                        DetailPeminjaman::where('id', $item->id)->update([
                            'tanggal_dikembalikan' => now()->toDateString(),
                            'status' => $kondisi === 'hilang'
                                ? 'hilang'
                                : 'dikembalikan',
                        ]);

                        // Memperbarui status eksemplar buku
                        EksemplarBuku::where('id', $item->eksemplar_buku_id)
                            ->update([
                                'status' => $kondisi === 'hilang'
                                    ? 'hilang'
                                    : 'tersedia',
                            ]);
                    }
                }

                // Mencatat aktivitas pengembalian
                LogHelper::record(
                    'Pengembalian buku atas nama ' . $anggota->nama
                );
            });

            return response()->json([
                'success' => true,
                'message' => 'Pengembalian buku berhasil disimpan.',
            ]);
        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first(),
            ], 422);
        }
    }

    // Menampilkan riwayat pengembalian
    public function riwayat()
    {
        $detailPengembalian = DetailPengembalian::with([
            'pengembalian.peminjaman.siswa.kelasData',
            'detailPeminjaman.eksemplarBuku.buku',
        ])
            ->latest()
            ->paginate(15);

        return view('pengembalian.riwayat', compact('detailPengembalian'));
    }

    public function lunasiDenda(DetailPengembalian $detailPengembalian)
    {
        // Pastikan denda memang ada
        if ($detailPengembalian->denda <= 0) {
            return redirect()->back()->with('error', 'Detail pengembalian ini tidak memiliki denda.');
        }

        // Pastikan denda belum lunas
        if ($detailPengembalian->status_denda !== 'belum_lunas') {
            return redirect()->back()->with('error', 'Denda ini sudah lunas atau tidak memiliki denda.');
        }

        // Mengubah status denda menjadi lunas
        $detailPengembalian->update([
            'status_denda' => 'lunas',
        ]);

        // Mencatat aktivitas
        LogHelper::record('Pembayaran denda berhasil dilunasi.');

        return redirect()->back()->with('success', 'Denda berhasil dilunasi!');
    }
}
