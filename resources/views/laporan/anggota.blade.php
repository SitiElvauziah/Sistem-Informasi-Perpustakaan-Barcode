@extends('layout.master')

@section('judul', 'Laporan Data Anggota')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <h5 class="fw-bold mb-1">Laporan Data Anggota</h5>
                <small class="text-muted">
                    Daftar seluruh anggota perpustakaan.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('laporan.anggota.export') }}"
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
                            <th width="60">No</th>
                            <th>NISN</th>
                            <th>Nama Anggota</th>
                            <th>Kelas</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($anggota as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nisn }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kelasData->nama_kelas ?? '-' }}</td>
                            <td>
                                @if ($item->status_anggota == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($item->status_anggota) }}
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data anggota.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-3">
                Total Anggota: {{ $anggota->count() }} orang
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
        .card-header button {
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
    }
</style>

@endsection