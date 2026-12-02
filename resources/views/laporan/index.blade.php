
@extends('layout.master')

@section('judul', 'Laporan Perpustakaan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Laporan Perpustakaan</h4>
        <p class="text-muted mb-0">
            Kelola dan lihat laporan data perpustakaan.
        </p>
    </div>

    <div class="row g-4">

    @if(Auth::user()->role === 'admin')
        <!-- Laporan Anggota -->
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 dashboard-card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bx bx-group fs-1 text-primary"></i>
                    </div>

                    <h5 class="fw-bold">Laporan Anggota</h5>

                    <p class="text-muted small">
                        Menampilkan seluruh data anggota perpustakaan.
                    </p>

                    <a href="{{ route('laporan.anggota') }}"
                       class="btn btn-primary btn-sm">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Buku -->
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 dashboard-card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bx bx-book fs-1 text-success"></i>
                    </div>

                    <h5 class="fw-bold">Laporan Buku</h5>

                    <p class="text-muted small">
                        Menampilkan data buku dan koleksi perpustakaan.
                    </p>

                    <a href="{{ route('laporan.buku') }}"
                       class="btn btn-primary btn-sm">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    @endif
        <!-- Laporan Peminjaman -->
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 dashboard-card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bx bx-book-open fs-1 text-warning"></i>
                    </div>

                    <h5 class="fw-bold">Laporan Peminjaman</h5>

                    <p class="text-muted small">
                        Menampilkan riwayat transaksi peminjaman buku.
                    </p>

                    <a href="{{ route('laporan.peminjaman') }}"
                       class="btn btn-primary btn-sm">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Pengembalian -->
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 dashboard-card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="bx bx-book-reader fs-1 text-info"></i>
                    </div>

                    <h5 class="fw-bold">Laporan Pengembalian</h5>

                    <p class="text-muted small">
                        Menampilkan riwayat transaksi pengembalian buku.
                    </p>

                    <a href="{{ route('laporan.pengembalian') }}"
                       class="btn btn-primary btn-sm">
                        Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .dashboard-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: all 0.25s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.09);
    }
</style>

@endsection
