<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use App\Helpers\LogHelper;
use App\Imports\BukuImport;
use App\Exports\BukuTemplateExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class BukuController extends Controller
{
    private function buatKodeBukuOtomatis()
    {
        $nomorTerakhir = Buku::query()
            ->whereRaw("kode_buku REGEXP '^BK[0-9]+$'")
            ->selectRaw("MAX(CAST(SUBSTRING(kode_buku, 3) AS UNSIGNED)) as nomor_terakhir")
            ->value('nomor_terakhir');

        $nomorBaru = ($nomorTerakhir ?? 0) + 1;

        return 'BK' . str_pad($nomorBaru, 5, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $buku = Buku::latest()->get();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        $kodeBuku = $this->buatKodeBukuOtomatis();

        return view('buku.create', compact('kodeBuku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kategori' => 'required|string|max:255',
            'jenis_peminjaman' => 'required|in:paket,umum',
            'tingkat' => 'nullable|in:7,8,9',
        ]);

        if ($request->jenis_peminjaman == 'paket' && !$request->tingkat) {
            return back()
                ->withErrors(['tingkat' => 'Tingkat kelas wajib diisi untuk buku paket.'])
                ->withInput();
        }

        $tingkat = $request->jenis_peminjaman == 'paket'
            ? $request->tingkat
            : null;

        Buku::create([
            'kode_buku' => $this->buatKodeBukuOtomatis(),
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'kategori' => $request->kategori,
            'jenis_peminjaman' => $request->jenis_peminjaman,
            'tingkat' => $tingkat,
        ]);

        LogHelper::record('Menambahkan data buku: ' . $request->judul_buku);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan!');
    }

    // Import data buku dari Excel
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
                new BukuImport,
                $request->file('file')
            );
        });

        LogHelper::record('Mengimpor data buku dari Excel');

        return redirect()->route('buku.index')
            ->with('success', 'Data buku dan eksemplar berhasil diimpor!');
    }

    // Download template Excel buku
    public function downloadTemplate()
    {
        return Excel::download(
            new BukuTemplateExport,
            'template_data_buku.xlsx'
        );
    }

    // Menampilkan halaman edit
    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    // Memperbarui data buku
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'kode_buku' => 'required|string|max:20|unique:buku,kode_buku,' . $buku->id,
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'kategori' => 'required|string|max:255',
            'jenis_peminjaman' => 'required|in:paket,umum',
            'tingkat' => 'nullable|in:7,8,9',
        ]);

        if ($request->jenis_peminjaman == 'paket' && !$request->tingkat) {
            return back()
                ->withErrors(['tingkat' => 'Tingkat kelas wajib diisi untuk buku paket.'])
                ->withInput();
        }

        $tingkat = $request->jenis_peminjaman == 'paket'
            ? $request->tingkat
            : null;

        $buku->update([
            'kode_buku' => $request->kode_buku,
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'kategori' => $request->kategori,
            'jenis_peminjaman' => $request->jenis_peminjaman,
            'tingkat' => $tingkat,
        ]);

        LogHelper::record('Memperbarui data buku: ' . $buku->judul_buku);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    // Menghapus data buku
    public function destroy(Buku $buku)
    {
        $memilikiEksemplar = EksemplarBuku::where('buku_id', $buku->id)->exists();

        if ($memilikiEksemplar) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak dapat dihapus karena masih memiliki data eksemplar!');
        }

        $buku->delete();

        LogHelper::record('Menghapus data buku: ' . $buku->judul_buku);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus!');
    }
}
