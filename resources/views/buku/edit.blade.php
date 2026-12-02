@extends('layout.master')

@section('judul', 'Edit Buku')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Form Edit Buku</h5>
                <small class="text-muted">
                    Ubah informasi buku yang sudah terdaftar di perpustakaan.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('buku.update', $buku->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Kode Buku -->
                    <div class="mb-3">
                        <label for="kode_buku" class="form-label">Kode Buku</label>
                        <input type="text"
                            name="kode_buku"
                            id="kode_buku"
                            class="form-control @error('kode_buku') is-invalid @enderror"
                            value="{{ old('kode_buku', $buku->kode_buku) }}"
                            placeholder="Masukkan kode buku"
                            required
                            readonly>

                        @error('kode_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Judul Buku -->
                    <div class="mb-3">
                        <label for="judul_buku" class="form-label">Judul Buku</label>
                        <input type="text"
                            name="judul_buku"
                            id="judul_buku"
                            class="form-control @error('judul_buku') is-invalid @enderror"
                            value="{{ old('judul_buku', $buku->judul_buku) }}"
                            placeholder="Masukkan judul buku"
                            required>

                        @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Penulis -->
                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text"
                            name="penulis"
                            id="penulis"
                            class="form-control @error('penulis') is-invalid @enderror"
                            value="{{ old('penulis', $buku->penulis) }}"
                            placeholder="Masukkan nama penulis"
                            required>

                        @error('penulis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Penerbit -->
                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text"
                            name="penerbit"
                            id="penerbit"
                            class="form-control @error('penerbit') is-invalid @enderror"
                            value="{{ old('penerbit', $buku->penerbit) }}"
                            placeholder="Masukkan nama penerbit"
                            required>

                        @error('penerbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tahun Terbit -->
                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number"
                            name="tahun_terbit"
                            id="tahun_terbit"
                            class="form-control @error('tahun_terbit') is-invalid @enderror"
                            value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                            placeholder="Contoh: 2024"
                            min="1900"
                            max="{{ date('Y') }}"
                            required>

                        @error('tahun_terbit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label for="kategori" class="form-label">Kategori Buku</label>

                        <select name="kategori"
                            id="kategori"
                            class="form-select @error('kategori') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Kategori --</option>

                            @foreach (['Pelajaran', 'Fiksi', 'Nonfiksi', 'Referensi', 'Pengetahuan Umum'] as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ old('kategori', $buku->kategori) == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach

                        </select>

                        @error('kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Peminjaman -->
                    <div class="mb-3">
                        <label for="jenis_peminjaman" class="form-label">
                            Jenis Peminjaman
                        </label>

                        <select name="jenis_peminjaman"
                            id="jenis_peminjaman"
                            class="form-select @error('jenis_peminjaman') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Jenis Peminjaman --</option>

                            <option value="paket"
                                {{ old('jenis_peminjaman', $buku->jenis_peminjaman) == 'paket' ? 'selected' : '' }}>
                                Buku Paket
                            </option>

                            <option value="umum"
                                {{ old('jenis_peminjaman', $buku->jenis_peminjaman) == 'umum' ? 'selected' : '' }}>
                                Buku Umum
                            </option>

                        </select>

                        @error('jenis_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tingkat Kelas -->
                    <div class="mb-3" id="tingkat_container">
                        <label for="tingkat" class="form-label">Tingkat Kelas</label>

                        <select name="tingkat"
                            id="tingkat"
                            class="form-select @error('tingkat') is-invalid @enderror">

                            <option value="">-- Pilih Tingkat --</option>

                            <option value="7"
                                {{ old('tingkat', $buku->tingkat) == '7' ? 'selected' : '' }}>
                                Kelas 7
                            </option>

                            <option value="8"
                                {{ old('tingkat', $buku->tingkat) == '8' ? 'selected' : '' }}>
                                Kelas 8
                            </option>

                            <option value="9"
                                {{ old('tingkat', $buku->tingkat) == '9' ? 'selected' : '' }}>
                                Kelas 9
                            </option>

                        </select>

                        @error('tingkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenis = document.getElementById('jenis_peminjaman');
        const tingkatContainer = document.getElementById('tingkat_container');
        const tingkat = document.getElementById('tingkat');

        function aturTingkat() {
            if (jenis.value === 'paket') {
                tingkatContainer.style.display = 'block';
                tingkat.required = true;
            } else {
                tingkatContainer.style.display = 'none';
                tingkat.required = false;
                tingkat.value = '';
            }
        }

        jenis.addEventListener('change', aturTingkat);
        aturTingkat();
    });
</script>

@endsection