@extends('layout.master')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Form Tambah Buku</h5>
                <small class="text-muted">
                    Masukkan informasi buku yang akan didaftarkan ke perpustakaan.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('buku.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="kode_buku" class="form-label">Kode Buku</label>
                        <input type="text" name="kode_buku" id="kode_buku"
                            class="form-control bg-light"
                            value="{{ $kodeBuku }}"
                            readonly
                            required>
                        <small class="text-muted">
                            Kode buku dibuat otomatis oleh sistem.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="judul_buku" class="form-label">Judul Buku</label>
                        <input type="text" name="judul_buku" id="judul_buku"
                            class="form-control"
                            placeholder="Masukkan judul buku" required>
                    </div>

                    <div class="mb-3">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input type="text" name="penulis" id="penulis"
                            class="form-control"
                            placeholder="Masukkan nama penulis" required>
                    </div>

                    <div class="mb-3">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input type="text" name="penerbit" id="penerbit"
                            class="form-control"
                            placeholder="Masukkan nama penerbit" required>
                    </div>

                    <div class="mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" id="tahun_terbit"
                            class="form-control"
                            placeholder="Contoh: 2024"
                            min="1900" max="2100" required>
                    </div>

                    <div class="mb-4">
                        <label for="kategori" class="form-label">Kategori Buku</label>
                        <select name="kategori" id="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Pelajaran">Pelajaran</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Nonfiksi">Nonfiksi</option>
                            <option value="Referensi">Referensi</option>
                            <option value="Pengetahuan Umum">Pengetahuan Umum</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Peminjaman</label>
                        <select name="jenis_peminjaman" id="jenis_peminjaman" class="form-select" required>
                            <option value="">-- Pilih Jenis Peminjaman --</option>
                            <option value="paket" {{ old('jenis_peminjaman') == 'paket' ? 'selected' : '' }}>
                                Buku Paket
                            </option>
                            <option value="umum" {{ old('jenis_peminjaman') == 'umum' ? 'selected' : '' }}>
                                Buku Umum
                            </option>
                        </select>
                        @error('jenis_peminjaman')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3" id="tingkat_container">
                        <label class="form-label">Tingkat Kelas</label>
                        <select name="tingkat" id="tingkat" class="form-select">
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="7" {{ old('tingkat') == '7' ? 'selected' : '' }}>Kelas 7</option>
                            <option value="8" {{ old('tingkat') == '8' ? 'selected' : '' }}>Kelas 8</option>
                            <option value="9" {{ old('tingkat') == '9' ? 'selected' : '' }}>Kelas 9</option>
                        </select>
                        @error('tingkat')
                        <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>
                            Simpan Buku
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