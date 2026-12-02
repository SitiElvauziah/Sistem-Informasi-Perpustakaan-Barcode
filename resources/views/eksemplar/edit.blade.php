@extends('layout.master')

@section('judul', 'Edit Eksemplar Buku')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Form Edit Eksemplar Buku</h5>
                <small class="text-muted">
                    Perbarui informasi eksemplar buku yang dipilih.
                </small>
            </div>

            <form action="{{ route('eksemplar.update', $eksemplar->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Buku</label>

                        <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror">
                            <option value="">-- Pilih Buku --</option>

                            @foreach ($buku as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('buku_id', $eksemplar->buku_id) == $item->id ? 'selected' : '' }}>
                                    {{ $item->judul_buku }}
                                </option>
                            @endforeach
                        </select>

                        @error('buku_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Barcode Eksemplar</label>

                        <input type="text"
                            name="barcode"
                            class="form-control @error('barcode') is-invalid @enderror"
                            value="{{ old('barcode', $eksemplar->barcode) }}"
                            placeholder="Masukkan barcode eksemplar">

                        @error('barcode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>

                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="tersedia" {{ old('status', $eksemplar->status) == 'tersedia' ? 'selected' : '' }}>
                                Tersedia
                            </option>

                            <option value="rusak" {{ old('status', $eksemplar->status) == 'rusak' ? 'selected' : '' }}>
                                Rusak
                            </option>

                            <option value="hilang" {{ old('status', $eksemplar->status) == 'hilang' ? 'selected' : '' }}>
                                Hilang
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('eksemplar.index') }}" class="btn btn-secondary">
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
