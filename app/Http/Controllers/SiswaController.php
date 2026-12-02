<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Helpers\LogHelper;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Imports\AnggotaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Exports\AnggotaTemplateExport;
use Picqer\Barcode\BarcodeGeneratorSVG;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with('kelasData')
            ->latest();

        // Filter berdasarkan status anggota
        if ($request->status && $request->status !== 'semua') {
            $query->where('status_anggota', $request->status);
        }

        $anggota = $query->get();

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        $daftarKelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('anggota.create', compact('daftarKelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string|max:20|unique:siswa,nisn',
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'status_anggota' => 'required|in:aktif,nonaktif',
        ]);

        // Membuat kode anggota otomatis dan memastikan tidak duplikat
        $nomor = Siswa::count() + 1;

        do {
            $kodeAnggota = 'AGT' . str_pad(
                $nomor,
                5,
                '0',
                STR_PAD_LEFT
            );

            $nomor++;
        } while (Siswa::where('barcode', $kodeAnggota)->exists());

        Siswa::create([
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'kelas_id' => $request->kelas_id,
            'barcode' => $kodeAnggota,
            'status_anggota' => $request->status_anggota,
        ]);

        LogHelper::record('Menambahkan anggota: ' . $request->nama);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan!');
    }


    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'Silakan pilih file Excel terlebih dahulu.',
            'file.mimes' => 'Format file harus Excel (.xlsx, .xls) atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        DB::transaction(function () use ($request) {
            Excel::import(
                new AnggotaImport,
                $request->file('file')
            );
        });

        LogHelper::record('Mengimpor data anggota dari Excel');

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diimpor!');
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new AnggotaTemplateExport,
            'template_data_anggota.xlsx'
        );
    }


    public function edit(Siswa $anggota)
    {
        $daftarKelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('anggota.edit', compact('anggota', 'daftarKelas'));
    }

    public function update(Request $request, Siswa $anggota)
    {
        $request->validate([
            'nisn' => 'required|string|max:20|unique:siswa,nisn,' . $anggota->id,
            'nama' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'barcode' => 'required|string|unique:siswa,barcode,' . $anggota->id,
            'status_anggota' => 'required|in:aktif,nonaktif',
        ]);

        $anggota->update([
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'kelas_id' => $request->kelas_id,
            'barcode' => $request->barcode,
            'status_anggota' => $request->status_anggota,
        ]);

        LogHelper::record('Memperbarui data anggota: ' . $anggota->nama);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(Siswa $anggota)
    {
        // Mengecek apakah anggota memiliki riwayat peminjaman
        $punyaRiwayat = Peminjaman
            ::where('siswa_id', $anggota->id)->exists();

        if ($punyaRiwayat) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman. Silakan ubah status menjadi nonaktif.');
        }

        // Menghapus anggota jika belum memiliki riwayat peminjaman
        $namaAnggota = $anggota->nama;

        $anggota->delete();

        LogHelper::record('Menghapus data anggota: ' . $namaAnggota);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus!');
    }

    public function cetak()
    {
        $anggota = Siswa::with('kelasData')
            ->latest()
            ->get();

        $generator = new BarcodeGeneratorSVG();

        foreach ($anggota as $item) {
            $item->barcode_svg = $generator->getBarcode(
                $item->barcode,
                $generator::TYPE_CODE_128,
                2,
                50
            );
        }

        return view('anggota.cetak', compact('anggota'));
    }
}
