@extends('layout.master')

@section('judul', 'Data Buku')

@section('content')

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 flex-wrap gap-2">

        @if ($errors->has('file'))
        <div id="bukuAlert"
            data-type="warning"
            data-message="{{ $errors->first('file') }}"
            hidden>
        </div>
        @elseif (session('error'))
        <div id="bukuAlert"
            data-type="warning"
            data-message="{{ session('error') }}"
            hidden>
        </div>
        @endif

        <h5 class="mb-0 fw-bold">Daftar Buku</h5>
        <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">

            {{-- Download Template --}}
            <a href="{{ route('buku.downloadTemplate') }}"
                class="btn btn-success btn-sm">
                <i class="bx bx-download me-1"></i>
                Download Template
            </a>

            {{-- Import Excel --}}
            <form action="{{ route('buku.import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="d-flex align-items-center gap-2">

                @csrf

                <input type="file"
                    name="file"
                    class="form-control form-control-sm"
                    style="width: 290px;"
                    accept=".xlsx,.xls,.csv"
                    required>

                <button type="submit" class="btn btn-info btn-sm text-white">
                    <i class="bx bx-upload me-1"></i>
                    Import
                </button>

            </form>

            {{-- Tambah Buku --}}
            <a href="{{ route('buku.create') }}"
                class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i>
                Tambah Buku Baru
            </a>

        </div>
    </div>

    <div class="p-4 pb-0">
        <label for="filterJenis" class="form-label fw-semibold">
            Filter Jenis Buku
        </label>

        <select id="filterJenis" class="form-select" style="max-width: 250px;">
            <option value="">Semua Buku</option>
            <option value="Buku Paket">Buku Paket</option>
            <option value="Buku Umum">Buku Umum</option>
        </select>
    </div>

    <div class="table-responsive p-4">
        <table id="myTable" class="table table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Jenis Peminjaman</th>
                    <th>Tingkat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($buku as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_buku }}</td>
                    <td class="fw-semibold">{{ $item->judul_buku }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->tahun_terbit }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>
                        @if ($item->jenis_peminjaman == 'paket')
                        <span class="badge bg-primary">Buku Paket</span>
                        @else
                        <span class="badge bg-success">Buku Umum</span>
                        @endif
                    </td>
                    <td>
                        {{ $item->tingkat ? 'Kelas ' . $item->tingkat : '-' }}
                    </td>
                    <td class="text-nowrap">
                        <div class="d-flex align-items-center flex-nowrap gap-1">

                            <a href="{{ route('buku.edit', $item->id) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button type="button"
                                class="btn btn-danger btn-sm shadow-none"
                                data-bs-toggle="modal"
                                data-bs-target="#hapusModal{{ $item->id }}">
                                Hapus
                            </button>

                        </div>

                        <div class="modal fade"
                            id="hapusModal{{ $item->id }}"
                            tabindex="-1">

                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Konfirmasi Hapus
                                        </h5>

                                        <button type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal">
                                        </button>
                                    </div>

                                    <div class="modal-body text-center py-4">
                                        <i class="bx bx-error-circle text-danger"
                                            style="font-size: 60px;"></i>

                                        <h5 class="fw-bold mt-3">
                                            Yakin ingin menghapus?
                                        </h5>

                                        <p class="text-muted mb-1">
                                            Data buku berikut akan dihapus:
                                        </p>

                                        <p class="fw-bold mb-0">
                                            {{ $item->judul_buku }}
                                        </p>

                                        <small class="text-muted">
                                            Kode Buku: {{ $item->kode_buku }}
                                        </small>
                                    </div>

                                    <div class="modal-footer justify-content-center">
                                        <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <form action="{{ route('buku.destroy', $item->id) }}"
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
                    <td colspan="10" class="text-center py-4 text-muted">
                        Belum ada data buku.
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
    $(document).ready(function() {
        var table = $('#myTable').DataTable({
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
                emptyTable: "Belum ada data buku",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });

        // Filter berdasarkan jenis buku
        $('#filterJenis').on('change', function() {
            var jenis = this.value;

            if (jenis === '') {
                table.column(7).search('').draw();
            } else {
                table.column(7).search('^' + jenis + '$', true, false).draw();
            }
        });
    });
</script>

{{-- Notifikasi Modal Buku --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alertElement = document.getElementById('bukuAlert');

        if (alertElement && typeof window.showAppAlert === 'function') {
            window.showAppAlert(
                alertElement.dataset.type,
                alertElement.dataset.message
            );
        }
    });
</script>

@endpush