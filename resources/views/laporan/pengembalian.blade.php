@extends('layout.master')

@section('judul', 'Laporan Pengembalian')

@section('content')

<div class="card shadow-sm">

    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <div>
            <h5 class="mb-0 fw-bold">Laporan Data Pengembalian</h5>
            <small class="text-muted">Daftar transaksi pengembalian buku perpustakaan.</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>

            <a href="{{ route('laporan.pengembalian.export', request()->query()) }}"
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
        <form action="{{ route('laporan.pengembalian') }}" method="GET" class="row g-3 mb-4">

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

                <a href="{{ route('laporan.pengembalian') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pengembalian</th>
                        <th>NISN</th>
                        <th>Nama Anggota</th>
                        <th>Kelas</th>
                        <th>Judul Buku</th>
                        <th>Barcode Buku</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>
                    @php $no = 1; @endphp

                    @forelse ($pengembalian as $item)
                    @foreach ($item->detailPengembalian as $detail)
                    <tr>
                        <td>{{ $no++ }}</td>

                        <td>{{ $item->tanggal_pengembalian }}</td>

                        <td>{{ $item->peminjaman->siswa->nisn ?? '-' }}</td>

                        <td>{{ $item->peminjaman->siswa->nama ?? '-' }}</td>

                        <td>
                            {{ $item->peminjaman->siswa->kelasData->nama_kelas ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->detailPeminjaman->eksemplarBuku->buku->judul_buku ?? '-' }}
                        </td>

                        <td>
                            {{ $detail->detailPeminjaman->eksemplarBuku->barcode ?? '-' }}
                        </td>

                        <td>
                            @if ($detail->status_pengembalian == 'sesuai')
                            <span class="badge bg-success">Sesuai</span>
                            @else
                            <span class="badge bg-danger">Hilang</span>
                            @endif
                        </td>

                        <td>
                            Rp{{ number_format($detail->denda, 0, ',', '.') }}
                        </td>

                        <td>{{ $item->user->name ?? '-' }}</td>
                    </tr>
                    @endforeach
                    @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted py-4">
                            Belum ada data pengembalian.
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="text-muted small mt-2">
            Total data pengembalian:
            {{ $pengembalian->sum(fn($item) => $item->detailPengembalian->count()) }}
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