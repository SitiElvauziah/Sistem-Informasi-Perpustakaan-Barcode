@extends('layout.master')

@section('judul', 'Laporan Data Buku')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="fw-bold mb-1">Laporan Data Buku</h5>
                <small class="text-muted">
                    Daftar seluruh koleksi buku perpustakaan.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('laporan.buku.export') }}"
                    class="btn btn-success btn-sm">
                    <i class="bx bx-download me-1"></i>
                    Export Excel
                </a>

                <button onclick="window.print()" class="btn btn-primary btn-sm">
                    <i class="bx bx-printer me-1"></i>
                    Cetak Laporan
                </button>
            </div>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Kategori</th>
                            <th>Tingkat</th>
                            <th>Jenis Peminjaman</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($buku as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kode_buku }}</td>
                            <td>{{ $item->judul_buku }}</td>
                            <td>{{ $item->penulis }}</td>
                            <td>{{ $item->penerbit }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                {{ $item->tingkat ? 'Kelas ' . $item->tingkat : '-' }}
                            </td>
                            <td>{{ $item->jenis_peminjaman }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data buku.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-3">
                Total Judul Buku: {{ $buku->count() }} judul
            </div>

            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i>
                    Kembali
                </a>
            </div>

        </div>
    </div>

</div>

<style>
    @media print {

        .layout-menu,
        .layout-navbar,
        .content-footer,
        .card-header button,
        .card-header a {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        body {
            background: white !important;
        }

        .card-body {
            padding: 0 !important;
        }

        table {
            font-size: 11px;
        }
    }
</style>

@endsection