
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogActivityController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan Register (belum login)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Semua halaman internal wajib login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data User - Admin saja
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::get('/anggota/download-template', [SiswaController::class, 'downloadTemplate'])
        ->name('anggota.downloadTemplate');

    // Import Data Anggota dari Excel
    Route::post('/anggota/import', [SiswaController::class, 'importExcel'])
        ->name('anggota.import');

    Route::get('/anggota/cetak', [SiswaController::class, 'cetak'])
        ->name('anggota.cetak');

    // Data Anggota
    Route::resource('anggota', SiswaController::class)
        ->parameters(['anggota' => 'anggota']);

    // Data Master - Admin saja
    Route::middleware('role:admin')->group(function () {

        // Download template Excel buku
        Route::get('/buku/download-template', [BukuController::class, 'downloadTemplate'])
            ->name('buku.downloadTemplate');

        // Import data buku dari Excel
        Route::post('/buku/import', [BukuController::class, 'importExcel'])
            ->name('buku.import');

        // CRUD Data Buku
        Route::resource('buku', BukuController::class)
            ->parameters(['buku' => 'buku']);

        // Data Eksemplar Buku
        Route::get('/eksemplar/cetak', [EksemplarBukuController::class, 'cetak'])
            ->name('eksemplar.cetak');

        Route::resource('eksemplar', EksemplarBukuController::class);

        // Data Tahun Ajaran
        Route::resource('tahun_ajaran', TahunAjaranController::class);

        // Data Kelas
        Route::resource('kelas', KelasController::class)
            ->parameters(['kelas' => 'kelas']);
    });

    // Peminjaman
    Route::post('/peminjaman/cari-anggota', [PeminjamanController::class, 'cariAnggota'])
        ->name('peminjaman.cariAnggota');

    Route::post('/peminjaman/cari-buku', [PeminjamanController::class, 'cariBuku'])
        ->name('peminjaman.cariBuku');

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    Route::post('/peminjaman/simpan', [PeminjamanController::class, 'simpan'])
        ->name('peminjaman.simpan');

    Route::get('/peminjaman/riwayat', [PeminjamanController::class, 'riwayat'])
        ->name('peminjaman.riwayat');

    // Pengembalian
    Route::post('/pengembalian/cari-anggota', [PengembalianController::class, 'cariAnggota'])
        ->name('pengembalian.cariAnggota');

    Route::get('/pengembalian', function () {
        return view('pengembalian.index');
    })->name('pengembalian.index');

    Route::post('/pengembalian/cari-buku', [PengembalianController::class, 'cariBuku'])
        ->name('pengembalian.cariBuku');

    Route::post('/pengembalian/simpan', [PengembalianController::class, 'simpan'])
        ->name('pengembalian.simpan');

    // Riwayat Pengembalian
    Route::get('/pengembalian/riwayat', [PengembalianController::class, 'riwayat'])
        ->name('pengembalian.riwayat');

    // Pelunasan Denda
    Route::post('/pengembalian/{detailPengembalian}/lunasi', [PengembalianController::class, 'lunasiDenda'])
        ->name('pengembalian.lunasiDenda');

    // Log Aktivitas - Admin saja
    Route::middleware('role:admin')->group(function () {

        Route::get('/log-activities', [LogActivityController::class, 'index'])
            ->name('log_activities.index');

        Route::delete('/log-activities/clear', [LogActivityController::class, 'destroyAll'])
            ->name('log_activities.clear');
    });

    // Laporan Perpustakaan - Admin dan Petugas
    Route::middleware('role:admin,staff')->group(function () {

        Route::prefix('laporan')->name('laporan.')->group(function () {

            Route::get('/', [LaporanController::class, 'index'])
                ->name('index');

            Route::get('/anggota', [LaporanController::class, 'anggota'])
                ->name('anggota');

            Route::get('/buku', [LaporanController::class, 'buku'])
                ->name('buku');

            Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])
                ->name('peminjaman');

            Route::get('/pengembalian', [LaporanController::class, 'pengembalian'])
                ->name('pengembalian');

            Route::get('/anggota/export', [LaporanController::class, 'exportAnggota'])
                ->name('anggota.export');

            Route::get('/buku/export', [LaporanController::class, 'exportBuku'])
                ->name('buku.export');

            Route::get('/peminjaman/export', [LaporanController::class, 'exportPeminjaman'])
                ->name('peminjaman.export');

            Route::get('/pengembalian/export', [LaporanController::class, 'exportPengembalian'])
                ->name('pengembalian.export');
        });
    });
});
