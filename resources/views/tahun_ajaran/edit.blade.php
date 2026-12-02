@extends('layout.master')

@section('judul', 'Edit Tahun Ajaran')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Form Edit Tahun Ajaran</h5>
                <small class="text-muted">
                    Perbarui informasi tahun ajaran.
                </small>
            </div>

            <form action="{{ route('tahun-ajaran.update', $tahun_ajaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tahun Ajaran</label>
                        <input type="text"
                            name="nama_tahun_ajaran"
                            class="form-control @error('nama_tahun_ajaran') is-invalid @enderror"
                            value="{{ old('nama_tahun_ajaran', $tahun_ajaran->nama_tahun_ajaran) }}"
                            placeholder="Contoh: 2026/2027">

                        @error('nama_tahun_ajaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Mulai</label>
                        <input type="date"
                            name="tanggal_mulai"
                            class="form-control @error('tanggal_mulai') is-invalid @enderror"
                            value="{{ old('tanggal_mulai', $tahun_ajaran->tanggal_mulai) }}">

                        @error('tanggal_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Selesai</label>
                        <input type="date"
                            name="tanggal_selesai"
                            class="form-control @error('tanggal_selesai') is-invalid @enderror"
                            value="{{ old('tanggal_selesai', $tahun_ajaran->tanggal_selesai) }}">

                        @error('tanggal_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status"
                            class="form-select @error('status') is-invalid @enderror">

                            <option value="aktif"
                                {{ old('status', $tahun_ajaran->status) == 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="nonaktif"
                                {{ old('status', $tahun_ajaran->status) == 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>

                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>
</div>

@endsection
