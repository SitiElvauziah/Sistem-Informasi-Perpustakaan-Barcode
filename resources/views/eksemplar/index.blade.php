
@extends('layout.master')

@section('judul', 'Eksemplar Buku')

@section('content')

{{-- Notifikasi Peringatan --}}
@if (session('error'))
    <div id="eksemplarAlert"
        data-type="warning"
        data-message="{{ session('error') }}"
        hidden>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Daftar Eksemplar Buku</h5>

        <div class="d-flex gap-2">
            <a href="{{ route('eksemplar.cetak') }}" class="btn btn-success btn-sm">
                <i class="bx bx-printer me-1"></i>
                Cetak Barcode
            </a>

            <a href="{{ route('eksemplar.create') }}" class="btn btn-primary btn-sm">
                + Tambah Eksemplar
            </a>
        </div>
    </div>

    <div class="table-responsive p-4">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barcode</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($eksemplar as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->barcode }}</td>
                    <td>{{ $item->buku->kode_buku }}</td>
                    <td class="fw-semibold">{{ $item->buku->judul_buku }}</td>
                    <td>{{ $item->buku->penulis }}</td>

                    <td>
                        @if ($item->status == 'tersedia')
                            <span class="badge bg-label-success">Tersedia</span>
                        @elseif ($item->status == 'dipinjam')
                            <span class="badge bg-label-warning">Dipinjam</span>
                        @elseif ($item->status == 'hilang')
                            <span class="badge bg-label-danger">Hilang</span>
                        @else
                            <span class="badge bg-label-secondary">Rusak</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('eksemplar.edit', $item->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <button type="button"
                            class="btn btn-danger btn-sm shadow-none"
                            data-bs-toggle="modal"
                            data-bs-target="#hapusModal{{ $item->id }}">
                            Hapus
                        </button>

                        <div class="modal fade"
                            id="hapusModal{{ $item->id }}"
                            tabindex="-1">

                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Konfirmasi Hapus
                                        </h5>

                                        <button type="button" class="btn-close"
                                            data-bs-dismiss="modal">
                                        </button>
                                    </div>

                                    <div class="modal-body text-center py-4">
                                        <i class="bx bx-error-circle text-danger mb-3"
                                            style="font-size: 55px;"></i>

                                        <h5 class="fw-bold">
                                            Yakin ingin menghapus?
                                        </h5>

                                        <p class="text-muted mb-2">
                                            Data eksemplar buku berikut akan dihapus:
                                        </p>

                                        <div class="fw-semibold">
                                            {{ $item->buku->judul_buku }}
                                        </div>

                                        <small class="text-muted">
                                            Barcode: {{ $item->barcode }}
                                        </small>
                                    </div>

                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <form action="{{ route('eksemplar.destroy', $item->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger">
                                                Ya, Hapus
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data eksemplar buku.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#myTable').DataTable({
            searchDelay: 0,
            pageLength: 10,
            lengthMenu: [10, 20, 50, 100],
            ordering: true,
            searching: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data eksemplar buku",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>

{{-- Notifikasi Modal Eksemplar --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alertElement = document.getElementById('eksemplarAlert');

        if (alertElement && typeof window.showAppAlert === 'function') {
            window.showAppAlert(
                alertElement.dataset.type,
                alertElement.dataset.message
            );
        }
    });
</script>

@endpush