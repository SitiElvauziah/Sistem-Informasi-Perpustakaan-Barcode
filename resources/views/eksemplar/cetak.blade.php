@extends('layout.master')

@section('judul', 'Cetak Barcode Eksemplar')

@section('content')

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('eksemplar.index') }}"
                class="btn btn-secondary btn-sm"
                title="Kembali">
                <i class="bx bx-arrow-back"></i>
            </a>

            <h5 class="mb-0 fw-bold">Cetak Barcode Eksemplar</h5>
        </div>

        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="bx bx-printer me-1"></i>
            Cetak Barcode
        </button>
    </div>

    <div class="card-body">
        <div class="row g-3">

            @forelse ($eksemplar as $item)
            <div class="col-md-4 col-sm-6">
                <div class="barcode-label text-center p-3">

                    <div class="fw-bold mb-1">
                        {{ $item->buku->judul_buku }}
                    </div>

                    <div class="barcode-image">
                        {!! $item->barcode_svg !!}
                    </div>

                    <small class="text-muted">
                        {{ $item->barcode }}
                    </small>

                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">
                Belum ada data eksemplar buku.
            </div>
            @endforelse

        </div>
    </div>
</div>

<style>
    .barcode-label {
        border: 1px dashed #999;
        border-radius: 6px;
        height: 150px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    .barcode-image svg {
        max-width: 100%;
        height: 50px;
    }

    @media print {
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            background: white !important;
        }

        .sidebar,
        .layout-navbar,
        .layout-menu,
        .card-header,
        .footer,
        .btn {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .card-body {
            padding: 0 !important;
        }

        .barcode-label {
            border: 1px dashed #999;
            height: 150px;
            break-inside: avoid;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .col-md-4 {
            width: 33.333333%;
            padding: 5px;
        }

        .barcode-label {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

@endsection