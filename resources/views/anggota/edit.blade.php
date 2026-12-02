@extends('layout.master')

@section('judul', 'Edit Anggota')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Edit Data Anggota</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- NISN -->
                    <div class="mb-3">
                        <label for="nisn" class="form-label">NISN</label>

                        <input type="text"
                            name="nisn"
                            id="nisn"
                            class="form-control @error('nisn') is-invalid @enderror"
                            value="{{ old('nisn', $anggota->nisn) }}"
                            placeholder="Masukkan NISN siswa"
                            required>

                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>

                        <input type="text"
                            name="nama"
                            id="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $anggota->nama) }}"
                            placeholder="Masukkan nama lengkap siswa"
                            required>

                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Kelas -->
                    <div class="mb-3">
                        <label for="kelas_id" class="form-label">Kelas</label>

                        <select name="kelas_id"
                            id="kelas_id"
                            class="form-select @error('kelas_id') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Kelas --</option>

                            @foreach ($daftarKelas as $kelas)
                                <option value="{{ $kelas->id }}"
                                    {{ old('kelas_id', $anggota->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                    {{ $kelas->nama_kelas }}
                                </option>
                            @endforeach

                        </select>

                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Barcode -->
                    <div class="mb-3">
                        <label for="barcode" class="form-label">Kode Barcode</label>

                        <input type="text"
                            name="barcode"
                            id="barcode"
                            class="form-control @error('barcode') is-invalid @enderror"
                            value="{{ old('barcode', $anggota->barcode) }}"
                            placeholder="Masukkan kode barcode kartu siswa"
                            required
                            readonly>

                        @error('barcode')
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
                                {{ old('status_anggota', $anggota->status_anggota) == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ old('status_anggota', $anggota->status_anggota) == 'nonaktif' ? 'selected' : '' }}>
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
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
