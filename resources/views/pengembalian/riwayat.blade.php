@extends('layout.master')

@section('judul', 'Riwayat Pengembalian')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold">Riwayat Pengembalian Buku</h5>

        <a href="{{ route('pengembalian.index') }}"
            class="btn btn-outline-primary">
            <i class="bx bx-arrow-back me-1"></i>
            Kembali ke Pengembalian
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Nama Anggota</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Judul Buku</th>
                        <th>Barcode</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($detailPengembalian as $item)
                    <tr>
                        <td>
                            {{ $detailPengembalian->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->pengembalian->tanggal_pengembalian)->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $item->pengembalian->peminjaman->siswa->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->peminjaman->siswa->nisn ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->peminjaman->siswa->kelasData->nama_kelas ?? '-' }}
                        </td>

                        <td>
                            {{ $item->detailPeminjaman->eksemplarBuku->buku->judul_buku ?? '-' }}
                        </td>

                        <td>
                            {{ $item->detailPeminjaman->eksemplarBuku->barcode ?? '-' }}
                        </td>

                        <td>
                            @if($item->status_pengembalian === 'sesuai')
                            <span class="badge bg-label-success">Sesuai</span>
                            @else
                            <span class="badge bg-label-danger">Hilang</span>
                            @endif
                        </td>

                        <td>
                            Rp {{ number_format($item->denda, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($item->status_denda === 'lunas')
                            <span class="badge bg-label-success">Lunas</span>
                            @elseif($item->status_denda === 'belum_lunas')
                            <span class="badge bg-label-warning">Belum Lunas</span>
                            @else
                            <span class="badge bg-label-secondary">Tidak Ada</span>
                            @endif
                        </td>

                        <td>
                            @if($item->status_denda === 'belum_lunas' && $item->denda > 0)

                            <button type="button"
                                class="btn btn-sm btn-success"
                                data-bs-toggle="modal"
                                data-bs-target="#modalLunasi{{ $item->id }}">
                                <i class="bx bx-check me-1"></i>
                                Lunasi
                            </button>

                            <!-- Modal Konfirmasi Pembayaran -->
                            <div class="modal fade"
                                id="modalLunasi{{ $item->id }}"
                                tabindex="-1"
                                aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">
                                                Konfirmasi Pembayaran Denda
                                            </h5>

                                            <button type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal"
                                                aria-label="Close">
                                            </button>
                                        </div>

                                        <div class="modal-body">

                                            <div class="text-center mb-3">
                                                <i class="bx bx-wallet text-warning"
                                                    style="font-size: 3rem;"></i>

                                                <h6 class="fw-bold mt-2">
                                                    Konfirmasi Pelunasan
                                                </h6>

                                                <p class="text-muted mb-0">
                                                    Pastikan pembayaran denda telah diterima
                                                    sebelum mengonfirmasi pelunasan.
                                                </p>
                                            </div>

                                            <div class="border rounded p-3 mb-3">
                                                <div class="mb-2">
                                                    <small class="text-muted">Judul Buku</small>
                                                    <div class="fw-semibold">
                                                        {{ $item->detailPeminjaman->eksemplarBuku->buku->judul_buku ?? '-' }}
                                                    </div>
                                                </div>

                                                <div>
                                                    <small class="text-muted">Jumlah Denda</small>
                                                    <div class="fw-bold text-danger fs-5">
                                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                                    </div>
                                                </div>
                                            </div>

                                            <p class="mb-0 text-center">
                                                Apakah pembayaran denda ini sudah diterima?
                                            </p>

                                        </div>

                                        <div class="modal-footer">

                                            <button type="button"
                                                class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <form action="{{ route('pengembalian.lunasiDenda', $item->id) }}"
                                                method="POST">
                                                @csrf

                                                <button type="submit" class="btn btn-success">
                                                    <i class="bx bx-check-circle me-1"></i>
                                                    Konfirmasi Pembayaran
                                                </button>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4">
                            Belum ada data pengembalian buku.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $detailPengembalian->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection