<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Halaman utama laporan
    public function index()
    {
        return view('laporan.index');
    }

    // Laporan data anggota
    // Laporan data anggota
    public function anggota()
    {
        $anggota = Siswa::with('kelasData')
            ->latest()
            ->get();

        return view('laporan.anggota', compact('anggota'));
    }


    public function exportAnggota()
    {
        $anggota = Siswa::with('kelasData')->get();

        $namaFile = 'laporan_data_anggota_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($anggota) {

            $file = fopen('php://output', 'w');

            // BOM agar karakter terbaca dengan baik di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'NISN',
                'Nama Anggota',
                'Kelas',
                'Status'
            ], ';');

            foreach ($anggota as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->nisn,
                    $item->nama,
                    $item->kelasData->nama_kelas ?? '-',
                    $item->status_anggota
                ], ';');
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


    // Laporan data buku
    public function buku()
    {
        $buku = Buku::latest()->get();

        return view('laporan.buku', compact('buku'));
    }


    public function exportBuku()
    {
        $buku = Buku::latest()->get();

        $namaFile = 'laporan_data_buku_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($buku) {

            $file = fopen('php://output', 'w');

            // BOM agar karakter terbaca dengan baik di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Kode Buku',
                'Judul Buku',
                'Penulis',
                'Penerbit',
                'Tahun Terbit',
                'Kategori',
                'Tingkat',
                'Jenis Peminjaman'
            ], ';');

            foreach ($buku as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->kode_buku,
                    $item->judul_buku,
                    $item->penulis,
                    $item->penerbit,
                    $item->tahun_terbit,
                    $item->kategori,
                    $item->tingkat ? 'Kelas ' . $item->tingkat : '-',
                    $item->jenis_peminjaman
                ], ';');
            }

            fclose($file);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


    // Laporan peminjaman
    public function peminjaman(Request $request)
    {
        $query = DetailPeminjaman::with([
            'peminjaman.siswa.kelasData',
            'eksemplarBuku.buku',
            'tahunAjaran'
        ]);

        // Filter berdasarkan bulan dan tahun
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->whereMonth('tanggal_peminjaman', $request->bulan)
                    ->whereYear('tanggal_peminjaman', $request->tahun);
            });
        }

        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $peminjaman = $query->latest()->get();

        return view('laporan.peminjaman', compact('peminjaman'));
    }


    public function exportPeminjaman(Request $request)
    {
        $query = DetailPeminjaman::with([
            'peminjaman.siswa.kelasData',
            'eksemplarBuku.buku',
            'tahunAjaran'
        ]);

        // Filter berdasarkan bulan dan tahun
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereHas('peminjaman', function ($q) use ($request) {
                $q->whereMonth('tanggal_peminjaman', $request->bulan)
                    ->whereYear('tanggal_peminjaman', $request->tahun);
            });
        }

        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $peminjaman = $query->latest()->get();

        $namaFile = 'laporan_peminjaman_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($peminjaman) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Tanggal Peminjaman',
                'NISN',
                'Nama Anggota',
                'Kelas',
                'Judul Buku',
                'Barcode Buku',
                'Tanggal Jatuh Tempo',
                'Status'
            ], ';');

            foreach ($peminjaman as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->peminjaman->tanggal_peminjaman ?? '-',
                    $item->peminjaman->siswa->nisn ?? '-',
                    $item->peminjaman->siswa->nama ?? '-',
                    $item->peminjaman->siswa->kelasData->nama_kelas ?? '-',
                    $item->eksemplarBuku->buku->judul_buku ?? '-',
                    $item->eksemplarBuku->barcode ?? '-',
                    $item->tanggal_jatuh_tempo ?? '-',
                    $item->status
                ], ';');
            }

            fclose($file);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }


    // Laporan pengembalian
    public function pengembalian(Request $request)
    {
        $query = Pengembalian::with([
            'peminjaman.siswa.kelasData',
            'detailPengembalian.detailPeminjaman.eksemplarBuku.buku',
            'detailPengembalian.detailPeminjaman.tahunAjaran',
            'user'
        ]);

        // Filter berdasarkan bulan dan tahun
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_pengembalian', $request->bulan)
                ->whereYear('tanggal_pengembalian', $request->tahun);
        }

        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('detailPengembalian.detailPeminjaman', function ($q) use ($request) {
                $q->where('tahun_ajaran_id', $request->tahun_ajaran_id);
            });
        }

        $pengembalian = $query->latest()->get();

        return view('laporan.pengembalian', compact('pengembalian'));
    }


    public function exportPengembalian(Request $request)
    {
        $query = Pengembalian::with([
            'peminjaman.siswa.kelasData',
            'detailPengembalian.detailPeminjaman.eksemplarBuku.buku',
            'detailPengembalian.detailPeminjaman.tahunAjaran',
            'user'
        ]);

        // Filter berdasarkan bulan dan tahun
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereMonth('tanggal_pengembalian', $request->bulan)
                ->whereYear('tanggal_pengembalian', $request->tahun);
        }

        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran_id')) {
            $query->whereHas('detailPengembalian.detailPeminjaman', function ($q) use ($request) {
                $q->where('tahun_ajaran_id', $request->tahun_ajaran_id);
            });
        }

        $pengembalian = $query->latest()->get();

        $namaFile = 'laporan_pengembalian_' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($pengembalian) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Tanggal Pengembalian',
                'NISN',
                'Nama Anggota',
                'Kelas',
                'Judul Buku',
                'Barcode Buku',
                'Kondisi',
                'Denda',
                'Petugas'
            ], ';');

            $no = 1;

            foreach ($pengembalian as $item) {
                foreach ($item->detailPengembalian as $detail) {
                    fputcsv($file, [
                        $no++,
                        $item->tanggal_pengembalian,
                        $item->peminjaman->siswa->nisn ?? '-',
                        $item->peminjaman->siswa->nama ?? '-',
                        $item->peminjaman->siswa->kelasData->nama_kelas ?? '-',
                        $detail->detailPeminjaman->eksemplarBuku->buku->judul_buku ?? '-',
                        $detail->detailPeminjaman->eksemplarBuku->barcode ?? '-',
                        $detail->status_pengembalian,
                        $detail->denda,
                        $item->user->name ?? '-'
                    ], ';');
                }
            }

            fclose($file);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
