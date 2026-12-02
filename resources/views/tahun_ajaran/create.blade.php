@extends('layout.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Form Tambah Tahun Ajaran</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('tahun_ajaran.store') }}" method="POST">
                    @csrf
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Tahun Ajaran</label>
                        <input type="text"
                            name="nama_tahun_ajaran"
                            class="form-control"
                            placeholder="Contoh: 2026/2027"
                            value="{{ old('nama_tahun_ajaran') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date"
                            name="tanggal_mulai"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date"
                            name="tanggal_selesai"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Tahun Ajaran</label>
                        <select name="status" class="form-select">
                            <option value="nonaktif">Tidak Aktif</option>
                            <option value="aktif">Aktif</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('tahun_ajaran.index') }}"
                            class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection