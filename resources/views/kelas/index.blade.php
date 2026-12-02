@extends('layout.master')

@section('judul', 'Data Kelas')

@section('content')

<div class="card">

    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Daftar Kelas</h5>

        <a href="{{ route('kelas.create') }}" class="btn btn-primary btn-sm">
            + Tambah Kelas
        </a>
    </div>

    <div class="table-responsive p-4">

        <table id="myTable" class="table table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftarKelas as $index => $kelas)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td class="fw-semibold">
                        {{ $kelas->nama_kelas }}
                    </td>

                    <td>
                        Kelas {{ $kelas->tingkat }}
                    </td>

                    <td>
                        <a href="{{ route('kelas.edit', $kelas->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <button type="button"
                            class="btn btn-danger btn-sm shadow-none"
                            data-bs-toggle="modal"
                            data-bs-target="#hapusModal{{ $kelas->id }}">
                            Hapus
                        </button>

                        <div class="modal fade"
                            id="hapusModal{{ $kelas->id }}"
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
                                            Data kelas berikut akan dihapus:
                                        </p>

                                        <p class="fw-bold mb-0">
                                            {{ $kelas->nama_kelas }}
                                        </p>

                                        <small class="text-muted">
                                            Tingkat: {{ $kelas->tingkat }}
                                        </small>

                                    </div>

                                    <div class="modal-footer justify-content-center">

                                        <button type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <form action="{{ route('kelas.destroy', $kelas->id) }}"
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
                    <td colspan="4" class="text-center py-4 text-muted">
                        Belum ada data kelas. Silakan tambah data baru.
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
                emptyTable: "Belum ada data kelas",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>
@endpush