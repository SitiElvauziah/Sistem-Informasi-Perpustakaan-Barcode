@extends('layout.master')

@section('judul', 'Edit Kelas')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Edit Kelas</h5>
                <small class="text-muted">Perbarui informasi kelas.</small>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kelas</label>
                        <input type="text"
                            name="nama_kelas"
                            class="form-control"
                            value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                            maxlength="5"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tingkat</label>
                        <select name="tingkat" class="form-select" required>
                            <option value="">-- Pilih Tingkat --</option>
                            <option value="7" {{ old('tingkat', $kelas->tingkat) == 7 ? 'selected' : '' }}>7</option>
                            <option value="8" {{ old('tingkat', $kelas->tingkat) == 8 ? 'selected' : '' }}>8</option>
                            <option value="9" {{ old('tingkat', $kelas->tingkat) == 9 ? 'selected' : '' }}>9</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('kelas.index') }}"
                            class="btn btn-secondary">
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
</div>

@endsection
