@extends('layout.master')

@section('judul', 'Data Anggota')

@section('content')



<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 flex-wrap gap-2">

        <h5 class="mb-0 fw-bold">Daftar Anggota</h5>

        <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">

            {{-- Download Template --}}
            <a href="{{ route('anggota.downloadTemplate') }}"
                class="btn btn-success btn-sm">
                <i class="bi bi-download me-1"></i>
                Download Template
            </a>

            {{-- Import Excel --}}
            <form action="{{ route('anggota.import') }}"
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
                    <i class="bi bi-upload me-1"></i>
                    Import
                </button>

            </form>

            {{-- Cetak Barcode Anggota --}}
            <a href="{{ route('anggota.cetak') }}"
                class="btn btn-success btn-sm">
                <i class="bx bx-printer me-1"></i>
                Cetak Barcode
            </a>

            {{-- Tambah Anggota --}}
            <a href="{{ route('anggota.create') }}"
                class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i>
                Tambah Anggota Baru
            </a>

        </div>
    </div>

    <div class="p-4">

        {{-- Area Filter dan Tabel --}}
        <div class="d-flex align-items-center gap-2 mb-3">

            <label class="fw-semibold mb-0">Filter Status:</label>

            <select id="filterStatus" class="form-select form-select-sm"
                style="width: 160px;">

                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>

            </select>

        </div>

        <div class="table-responsive text-nowrap ">

            <table id="myTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Barcode</th>
                        <th>Status</th>
                        <th style="width: 220px; min-width: 220px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($anggota as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nisn }}</td>
                        <td class="fw-semibold">{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelasData->nama_kelas ?? '-' }}</td>
                        <td>{{ $siswa->barcode }}</td>

                        <td>
                            @if ($siswa->status_anggota == 'aktif')
                            <span class="badge bg-label-success">Aktif</span>
                            @else
                            <span class="badge bg-label-danger">Nonaktif</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center gap-1">

                                <a href="{{ route('anggota.edit', $siswa->id) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <button type="button"
                                    class="btn btn-danger btn-sm shadow-none"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapusModal{{ $siswa->id }}">
                                    Hapus
                                </button>

                            </div>

                            {{-- Modal Konfirmasi Hapus --}}
                            <div class="modal fade" id="hapusModal{{ $siswa->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                                            <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body text-center py-4">
                                            <i class="bx bx-error-circle text-danger"
                                                style="font-size: 60px;"></i>

                                            <h5 class="fw-bold mt-3">Yakin ingin menghapus?</h5>

                                            <p class="text-muted mb-1">
                                                Data anggota berikut akan dihapus:
                                            </p>

                                            <p class="fw-bold mb-0">
                                                {{ $siswa->nama }}
                                            </p>

                                            <small class="text-muted">
                                                NISN: {{ $siswa->nisn }}
                                            </small>
                                        </div>

                                        <div class="modal-footer justify-content-center">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <form action="{{ route('anggota.destroy', $siswa->id) }}"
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
                    @endforeach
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
                    emptyTable: "Belum ada data anggota",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Selanjutnya"
                    }
                }
            });

            // Filter Status
            $('#filterStatus').on('change', function() {

                var status = this.value;

                if (status === '') {
                    table.column(5).search('').draw();
                } else {
                    table.column(5).search(
                        '^' + status + '$',
                        true,
                        false
                    ).draw();
                }

            });
        });
    </script>

    {{-- Notifikasi Modal Hapus Anggota --}}

    @if (session('error'))
        <div id="anggotaDeleteAlert"
            data-type="warning"
            data-message="{{ session('error') }}"
            hidden>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertElement = document.getElementById('anggotaDeleteAlert');

            if (alertElement && typeof window.showAppAlert === 'function') {
                window.showAppAlert(
                    alertElement.dataset.type,
                    alertElement.dataset.message
                );
            }
        });
    </script>
    
    @endpush