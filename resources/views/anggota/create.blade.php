@extends('layout.master')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Tambah Anggota Baru</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('anggota.store') }}" method="POST">
                    @csrf

                    <!-- NISN -->
                    <div class="mb-3">
                        <label for="nisn" class="form-label">
                            NISN
                        </label>

                        <input type="text"
                            name="nisn"
                            id="nisn"
                            class="form-control @error('nisn') is-invalid @enderror"
                            value="{{ old('nisn') }}"
                            placeholder="Masukkan NISN siswa"
                            required>

                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            name="nama"
                            id="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap siswa"
                            required>

                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kelas -->
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">
                            Kelas
                        </label>

                        <select name="kelas_id"
                            id="kelas_id"
                            class="form-select @error('kelas_id') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Kelas --</option>

                            @foreach ($daftarKelas as $kelas)
                                <option value="{{ $kelas->id }}"
                                    {{ old('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach

                        </select>

                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status_anggota" class="form-label">
                            Status Anggota
                        </label>

                        <select name="status_anggota"
                            id="status_anggota"
                            class="form-select @error('status_anggota') is-invalid @enderror"
                            required>

                            <option value="aktif"
                                {{ old('status_anggota', 'aktif') == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ old('status_anggota') == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                        </select>

                        @error('status_anggota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('anggota.index') }}"
                            class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>
                            Simpan Anggota
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
