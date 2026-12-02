<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Buku;
use App\Models\EksemplarBuku;
use App\Models\DetailPeminjaman;
use App\Models\LogActivity;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Siswa::where('status_anggota', 'aktif')->count();

        $totalBuku = Buku::count();

        $eksemplarTersedia = EksemplarBuku::where('status', 'tersedia')
            ->count();

        $peminjamanAktif = DetailPeminjaman::where('status', 'dipinjam')
            ->count();

        $peminjamanHariIni = Peminjaman::whereDate('tanggal_peminjaman', today())
            ->count();

        $pengembalianHariIni = Pengembalian::whereDate('tanggal_pengembalian', today())
            ->count();

        // Mengambil 5 aktivitas terbaru khusus Admin
        $aktivitasTerbaru = collect();

        if (Auth::user()->role === 'admin') {
            $aktivitasTerbaru = LogActivity::with('user')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard.index', compact(
            'totalAnggota',
            'totalBuku',
            'eksemplarTersedia',
            'peminjamanAktif',
            'aktivitasTerbaru',
            'peminjamanHariIni',
            'pengembalianHariIni'
        ));
    }
}
