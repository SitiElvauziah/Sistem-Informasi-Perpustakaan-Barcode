
@extends('layout.master')

@section('judul', 'Data Tahun Ajaran')

@section('content')

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Daftar Tahun Ajaran</h5>

        <a href="{{ route('tahun_ajaran.create') }}" class="btn btn-primary btn-sm">
            + Tambah Tahun Ajaran
        </a>
    </div>

    <div class="table-responsive p-4">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tahun Ajaran</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tahunAjaran as $index => $tahun)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td class="fw-semibold">
                        {{ $tahun->nama_tahun_ajaran }}
                    </td>

                    <td>{{ $tahun->tanggal_mulai }}</td>
                    <td>{{ $tahun->tanggal_selesai }}</td>

                    <td>
                        @if ($tahun->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('tahun_ajaran.edit', $tahun->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <button type="button"
                            class="btn btn-danger btn-sm shadow-none"
                            data-bs-toggle="modal"
                            data-bs-target="#hapusModal{{ $tahun->id }}">
                            Hapus
                        </button>

                        <div class="modal fade"
                            id="hapusModal{{ $tahun->id }}"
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
                                            Data tahun ajaran berikut akan dihapus:
                                        </p>

                                        <div class="fw-semibold">
                                            {{ $tahun->nama_tahun_ajaran }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $tahun->tanggal_mulai }} s.d. {{ $tahun->tanggal_selesai }}
                                        </small>
                                    </div>

                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <form action="{{ route('tahun_ajaran.destroy', $tahun->id) }}"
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
                    <td colspan="6" class="text-center py-4 text-muted">
                        Belum ada data tahun ajaran.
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
                emptyTable: "Belum ada data tahun ajaran",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Selanjutnya"
                }
            }
        });
    });
</script>
@endpush
