@extends('layout.master')

@section('judul', 'Dashboard')

@section('content')

{{-- Sambutan --}}
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="d-flex align-items-center row">
                <div class="col-sm-7">
                    <div class="card-body">
                        <h4 class="card-title text-primary mb-2">
                            Selamat datang, {{ Auth::user()?->name ?? 'Pengguna' }}! 🎉
                        </h4>

                        <p class="mb-3">
                            Selamat bekerja di Sistem Informasi Perpustakaan.
                            Kelola data anggota, koleksi buku, dan transaksi
                            perpustakaan dengan lebih mudah.
                        </p>

                        <span class="badge bg-label-primary">
                            {{ ucfirst(Auth::user()?->role ?? 'Pengguna') }}
                        </span>
                    </div>
                </div>

                <div class="col-sm-5 text-center">
                    <div class="card-body pb-0">
                        <img
                            src="{{ asset('img/illustrations/man-with-laptop-light.png') }}"
                            height="140"
                            alt="Ilustrasi Dashboard">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Statistik --}}
<div class="row">

    {{-- Total Anggota --}}
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fw-semibold d-block mb-1">
                            Total Anggota Aktif
                        </span>
                        <h3 class="card-title mb-2">
                            {{ $totalAnggota }}
                        </h3>
                        <small class="text-muted">Siswa terdaftar</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-group fs-3"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Buku --}}
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fw-semibold d-block mb-1">
                            Total Buku
                        </span>
                        <h3 class="card-title mb-2">
                            {{ $totalBuku }}
                        </h3>
                        <small class="text-muted">Judul buku</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-book fs-3"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Eksemplar Tersedia --}}
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fw-semibold d-block mb-1">
                            Eksemplar Tersedia
                        </span>
                        <h3 class="card-title mb-2">
                            {{ $eksemplarTersedia }}
                        </h3>
                        <small class="text-muted">Buku siap dipinjam</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-book-open fs-3"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Peminjaman Aktif --}}
    <div class="col-lg-3 col-md-6 col-12 mb-4">
        <div class="card h-100 dashboard-card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fw-semibold d-block mb-1">
                            Peminjaman Aktif
                        </span>
                        <h3 class="card-title mb-2">
                            {{ $peminjamanAktif }}
                        </h3>
                        <small class="text-muted">Belum dikembalikan</small>
                    </div>
                    <div class="avatar">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-transfer fs-3"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>



{{-- Aktivitas dan Ringkasan Transaksi --}}
<div class="row align-items-start">

    @if(Auth::user()->role === 'admin')
    {{-- Aktivitas Terbaru --}}
    <div class="col-lg-7 col-12 mb-4">
        <div class="card shadow-sm dashboard-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Aktivitas Terbaru</h5>
                <a href="{{ route('log_activities.index') }}"
                    class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>

            <div class="card-body">

                @forelse ($aktivitasTerbaru as $aktivitas)

                <div class="d-flex align-items-start mb-3">

                    <div class="avatar me-3">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-history fs-4"></i>
                        </span>
                    </div>

                    <div class="flex-grow-1">
                        <h6 class="mb-1">
                            {{ $aktivitas->subject }}
                        </h6>

                        <small class="text-muted">
                            Oleh: {{ $aktivitas->user->name ?? 'Pengguna' }}
                        </small>

                        <br>

                        <small class="text-muted">
                            {{ $aktivitas->created_at->format('d-m-Y H:i') }}
                        </small>
                    </div>

                </div>

                @if (!$loop->last)
                <hr>
                @endif

                @empty

                <div class="text-center py-3">
                    <i class="bx bx-history fs-1 text-muted"></i>
                    <p class="text-muted mb-0">
                        Belum ada aktivitas tercatat.
                    </p>
                </div>

                @endforelse

            </div>
        </div>
    </div>
    @endif

    {{-- Ringkasan Transaksi --}}
    <div class="col-lg-5 col-12 mb-4">
        <div class="card shadow-sm dashboard-card">
            <div class="card-header">
                <h5 class="mb-0">Ringkasan Transaksi</h5>
                <small class="text-muted">Transaksi hari ini</small>
            </div>

            <div class="card-body">

                {{-- Peminjaman Hari Ini --}}
                <div class="d-flex align-items-center mb-4">
                    <div class="avatar me-3">
                        <span class="avatar-initial rounded bg-label-warning">
                            <i class="bx bx-book fs-3"></i>
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block">
                            Peminjaman Hari Ini
                        </small>
                        <h4 class="mb-0">
                            {{ $peminjamanHariIni }}
                        </h4>
                    </div>
                </div>

                <hr>

                {{-- Pengembalian Hari Ini --}}
                <div class="d-flex align-items-center mt-4">
                    <div class="avatar me-3">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-check-circle fs-3"></i>
                        </span>
                    </div>

                    <div>
                        <small class="text-muted d-block">
                            Pengembalian Hari Ini
                        </small>
                        <h4 class="mb-0">
                            {{ $pengembalianHariIni }}
                        </h4>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<style>
    /* ===== DASHBOARD CARD ===== */

    .dashboard-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(23, 59, 104, 0.07);
        transition: all 0.25s ease;
        background: #ffffff;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(23, 59, 104, 0.13);
    }

    .dashboard-card .card-header {
        padding: 18px 20px 12px;
        background: transparent;
        border-bottom: none;
    }

    .dashboard-card .card-body {
        padding: 18px 20px;
    }

    .dashboard-card h5 {
        font-weight: 700;
        color: #173B68;
    }

    .dashboard-card h3,
    .dashboard-card h4 {
        font-weight: 800;
        color: #263b59;
    }

    .dashboard-card hr {
        margin: 12px 0;
        opacity: 0.12;
    }

    /* ===== WARNA CARD STATISTIK ===== */

    /* Anggota - Biru */
    .row>.col-lg-3:nth-child(1) .dashboard-card {
        border-top: 4px solid #3979c5;
    }

    /* Buku - Ungu */
    .row>.col-lg-3:nth-child(2) .dashboard-card {
        border-top: 4px solid #8b5cf6;
    }

    /* Eksemplar - Hijau Teal */
    .row>.col-lg-3:nth-child(3) .dashboard-card {
        border-top: 4px solid #20b89a;
    }

    /* Peminjaman - Oranye */
    .row>.col-lg-3:nth-child(4) .dashboard-card {
        border-top: 4px solid #f59e0b;
    }

    /* ===== ICON STATISTIK ===== */

    .dashboard-card .avatar-initial {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px !important;
        transition: transform 0.25s ease;
    }

    .dashboard-card:hover .avatar-initial {
        transform: scale(1.08);
    }

    /* ===== CARD SAMBUTAN ===== */

    .row.mb-4 .card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(135deg, #ffffff 0%, #edf5ff 100%);
        box-shadow: 0 5px 18px rgba(23, 59, 104, 0.07);
    }

    .row.mb-4 .card-title {
        color: #2457A7;
        font-weight: 800;
    }

    /* ===== CARD AKTIVITAS DAN TRANSAKSI ===== */

    .dashboard-card .card-header h5 {
        font-size: 16px;
    }

    .dashboard-card .text-muted {
        color: #8292a8 !important;
    }

    /* ===== RESPONSIVE ===== */

    @media (max-width: 991px) {
        .dashboard-card {
            margin-bottom: 16px;
        }
    }

    /* ===== AKTIVITAS TERBARU ===== */
    .dashboard-card .card-body {
        padding: 20px;
    }

    /* Jarak ikon dengan teks */
    .dashboard-card .avatar {
        margin-right: 14px !important;
        flex-shrink: 0;
    }

    /* Jarak antar aktivitas */
    .dashboard-card .card-body .d-flex {
        gap: 12px;
    }

    /* Ruang setiap aktivitas */
    .dashboard-card .card-body hr {
        margin: 18px 0 !important;
        opacity: 0.08;
    }
</style>

@endsection