@extends('layout.master')

@section('judul', 'Riwayat Peminjaman')

@section('content')

<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Riwayat Peminjaman</h5>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
            <i class="bx bx-arrow-back me-1"></i>
            Kembali
        </a>
    </div>

    <div class="card-body">

        {{-- Filter Tingkat dan Kelas --}}
        <form action="{{ route('peminjaman.riwayat') }}" method="GET"
            class="row g-3 mb-4 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold">Tingkat</label>
                <select name="tingkat" id="filterTingkat" class="form-select">
                    <option value="">Semua Tingkat</option>
                    <option value="7" {{ request('tingkat') == '7' ? 'selected' : '' }}>Tingkat 7</option>
                    <option value="8" {{ request('tingkat') == '8' ? 'selected' : '' }}>Tingkat 8</option>
                    <option value="9" {{ request('tingkat') == '9' ? 'selected' : '' }}>Tingkat 9</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Kelas</label>
                <select name="kelas" id="filterKelas" class="form-select">
                    <option value="">Semua Kelas</option>

                    @foreach ($kelas as $itemKelas)
                    <option
                        value="{{ $itemKelas->nama_kelas }}"
                        data-tingkat="{{ $itemKelas->tingkat }}"
                        {{ request('kelas') == $itemKelas->nama_kelas ? 'selected' : '' }}>
                        {{ $itemKelas->nama_kelas }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-filter-alt me-1"></i>
                    Filter
                </button>

                <a href="{{ route('peminjaman.riwayat') }}" class="btn btn-secondary">
                    <i class="bx bx-reset me-1"></i>
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Peminjaman</th>
                        <th>Nama Anggota</th>
                        <th>Petugas</th>
                        <th>Jumlah Buku</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($peminjaman as $item)
                    <tr>
                        <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal_peminjaman }}</td>
                        <td>{{ $item->siswa->nama ?? '-' }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->detailPeminjaman->count() }} buku</td>
                        <td>
                            @if ($item->detailPeminjaman->where('status', 'dipinjam')->count() > 0)
                            <span class="badge bg-warning">Masih Dipinjam</span>
                            @else
                            <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $peminjaman->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tingkatSelect = document.getElementById('filterTingkat');
        const kelasSelect = document.getElementById('filterKelas');

        function sesuaikanKelas() {
            const tingkat = tingkatSelect.value;
            const opsiKelas = kelasSelect.querySelectorAll('option[data-tingkat]');

            opsiKelas.forEach(function(option) {
                const cocok = tingkat === '' || option.dataset.tingkat === tingkat;

                option.hidden = !cocok;
                option.disabled = !cocok;
            });

            // Jika kelas yang dipilih tidak sesuai tingkat,
            // kembalikan pilihan kelas menjadi Semua Kelas.
            const kelasTerpilih = kelasSelect.selectedOptions[0];

            if (kelasTerpilih && kelasTerpilih.dataset.tingkat) {
                if (kelasTerpilih.dataset.tingkat !== tingkat && tingkat !== '') {
                    kelasSelect.value = '';
                }
            }
        }

        tingkatSelect.addEventListener('change', sesuaikanKelas);

        // Jalankan juga saat halaman pertama kali dibuka
        sesuaikanKelas();
    });
</script>
@endsection