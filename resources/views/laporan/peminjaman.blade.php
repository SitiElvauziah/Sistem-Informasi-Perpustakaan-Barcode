@extends('layout.master')

@section('judul', 'Laporan Peminjaman')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="mb-0 fw-bold">Laporan Data Peminjaman</h5>
            <small class="text-muted">Daftar transaksi peminjaman buku perpustakaan.</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('laporan.peminjaman.export', request()->query()) }}"
                class="btn btn-success btn-sm">
                <i class="bx bx-download me-1"></i> Export Excel
            </a>

            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bx bx-printer me-1"></i>
                Cetak
            </button>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('laporan.peminjaman') }}" method="GET" class="row g-3 mb-4">

            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    <option value="">Semua Bulan</option>
                    @foreach (range(1, 12) as $bulan)
                    <option value="{{ $bulan }}"
                        {{ request('bulan') == $bulan ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    <option value="">Semua Tahun</option>
                    @foreach (range(date('Y') - 2, date('Y') + 1) as $tahun)
                    <option value="{{ $tahun }}"
                        {{ request('tahun') == $tahun ? 'selected' : '' }}>
                        {{ $tahun }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tahun Ajaran</label>
                <select name="tahun_ajaran_id" class="form-select">
                    <option value="">Semua Tahun Ajaran</option>
                    @foreach (\App\Models\TahunAjaran::orderBy('tanggal_mulai')->get() as $ta)
                    <option value="{{ $ta->id }}"
                        {{ request('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                        {{ $ta->nama_tahun_ajaran }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-filter-alt me-1"></i> Filter
                </button>
                <a href="{{ route('laporan.peminjaman') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Peminjaman</th>
                        <th>NISN</th>
                        <th>Nama Anggota</th>
                        <th>Kelas</th>
                        <th>Judul Buku</th>
                        <th>Barcode Buku</th>
                        <th>Tanggal Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($peminjaman as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->peminjaman->tanggal_peminjaman ?? '-' }}</td>
                        <td>{{ $item->peminjaman->siswa->nisn ?? '-' }}</td>
                        <td>{{ $item->peminjaman->siswa->nama ?? '-' }}</td>
                        <td>{{ $item->peminjaman->siswa->kelasData->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->eksemplarBuku->buku->judul_buku ?? '-' }}</td>
                        <td>{{ $item->eksemplarBuku->barcode ?? '-' }}</td>
                        <td>{{ $item->tanggal_jatuh_tempo ?? '-' }}</td>
                        <td>
                            @if ($item->status == 'dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                            @elseif ($item->status == 'dikembalikan')
                            <span class="badge bg-success">Dikembalikan</span>
                            @elseif ($item->status == 'hilang')
                            <span class="badge bg-danger">Hilang</span>
                            @else
                            <span class="badge bg-secondary">{{ $item->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="text-muted small mt-2">
            Total data peminjaman: {{ $peminjaman->count() }}
        </div>

        <div class="d-flex justify-content-end mt-3">
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                Kembali
            </a>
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
    }
</style>

@endsection