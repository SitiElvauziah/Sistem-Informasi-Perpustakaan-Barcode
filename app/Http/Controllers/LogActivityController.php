<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use Illuminate\Http\Request;

class LogActivityController extends Controller
{
    /**
     * Menampilkan daftar riwayat aktivitas log.
     */
    public function index()
    {
        // Ambil data log beserta informasi user terhubung
        $logs = LogActivity::with('user')->latest()->get();
        return view('log_activities.index', compact('logs'));
    }
    /**
     * Menghapus seluruh catatan log (Clear Log)
     */
    public function destroyAll()
    {
        LogActivity::truncate();
        return redirect()->back()->with('success', 'Seluruh riwayat log aktivitas berhasil dibersihkan!');
    }
}
