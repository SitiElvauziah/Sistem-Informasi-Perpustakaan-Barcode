@extends('layout.master')

@section('judul', 'Tambah Eksemplar Buku')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-sm">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Form Tambah Eksemplar Buku</h5>
                <small class="text-muted">
                    Tambahkan beberapa salinan fisik buku sekaligus.
                </small>
            </div>

            <div class="card-body">

                <form action="{{ route('eksemplar.store') }}" method="POST">
                    @csrf

                    <!-- Pilih Buku -->
                    <div class="mb-3">
                        <label for="buku_id" class="form-label">
                            Judul Buku <span class="text-danger">*</span>
                        </label>

                        <select name="buku_id" id="buku_id"
                            class="form-select @error('buku_id') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Buku --</option>

                            @foreach ($buku as $item)
                            <option value="{{ $item->id }}"
                                {{ old('buku_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_buku }} - {{ $item->judul_buku }}
                            </option>
                            @endforeach

                        </select>

                        @error('buku_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if ($buku->isEmpty())
                        <small class="text-danger">
                            Belum ada data buku. Silakan tambahkan data buku terlebih dahulu.
                        </small>
                        @endif
                    </div>

                    <!-- Jumlah Eksemplar -->
                    <div class="mb-4">
                        <label for="jumlah" class="form-label">
                            Jumlah Eksemplar <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                            name="jumlah"
                            id="jumlah"
                            class="form-control @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            max="500"
                            placeholder="Masukkan jumlah eksemplar"
                            required>

                        @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Masukkan jumlah salinan buku yang akan dibuat.
                            Maksimal 500 eksemplar dalam satu kali input.
                        </small>
                    </div>

                    {{-- Informasi Modal --}}
                    <div id="infoEksemplar"
                        data-type="info"
                        data-message="Barcode akan dibuat secara otomatis oleh sistem dan setiap eksemplar memiliki barcode yang berbeda. Status awal eksemplar adalah tersedia."
                        hidden>
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('eksemplar.index') }}"
                            class="btn btn-secondary">
                            <i class="bx bx-arrow-back me-1"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary"
                            {{ $buku->isEmpty() ? 'disabled' : '' }}>
                            <i class="bx bx-save me-1"></i>
                            Simpan Eksemplar
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alertElement = document.getElementById('infoEksemplar');

        if (alertElement && typeof window.showAppAlert === 'function') {
            window.showAppAlert(
                alertElement.dataset.type,
                alertElement.dataset.message
            );
        }
    });
</script>

@endsection