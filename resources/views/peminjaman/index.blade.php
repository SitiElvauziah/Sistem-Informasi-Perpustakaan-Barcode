@extends('layout.master')

@section('judul', 'Transaksi Peminjaman')

@section('content')

<div class="d-flex justify-content-end mb-3 ">
    <a href="{{ route('peminjaman.riwayat') }}"
        class="btn btn-primary">
        <i class="bx bx-history me-1"></i>
        Riwayat Peminjaman
    </a>
</div>

<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Transaksi Peminjaman</h5>
        <small class="text-muted">
            Scan barcode anggota dan buku untuk melakukan peminjaman.
        </small>
    </div>

    <div class="card-body">

        {{-- DATA ANGGOTA --}}
        <h6 class="fw-bold mb-3">1. Data Anggota</h6>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Barcode Anggota</label>
                <div class="input-group">
                    <input type="text" id="barcodeAnggota"
                        class="form-control"
                        placeholder="Scan barcode kartu anggota">

                    <button class="btn btn-primary" type="button"
                        id="btnCariAnggota">
                        Cari
                    </button>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <label class="form-label">NISN</label>
                <input type="text" id="nisn" class="form-control" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Nama Anggota</label>
                <input type="text" id="namaAnggota" class="form-control" readonly>
            </div>

            <div class="col-md-4">
                <label class="form-label">Kelas</label>
                <input type="text" id="kelas" class="form-control" readonly>
            </div>
        </div>

        <hr>

        {{-- DATA BUKU --}}
        <h6 class="fw-bold mb-3">2. Daftar Buku</h6>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Barcode Buku</label>
                <div class="input-group">
                    <input type="text" id="barcodeBuku"
                        class="form-control"
                        placeholder="Scan barcode buku">

                    <button class="btn btn-primary" type="button"
                        id="btnCariBuku">
                        Cari
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Barcode</th>
                        <th>Judul Buku</th>
                        <th>Jenis Peminjaman</th>
                        <th>Tingkat</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftarBuku">
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada buku yang dipindai.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="button" class="btn btn-success" id="btnSimpan">
                Simpan Peminjaman
            </button>
        </div>

    </div>
</div>

<!-- Modal Konfirmasi Hapus Buku -->
<div class="modal fade" id="modalKonfirmasiHapusBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content app-alert-content">

            <div class="modal-body text-center py-4 px-4">

                <div class="app-alert-icon app-alert-warning mb-3">
                    <i class="bx bx-error"></i>
                </div>

                <h4 class="mb-2" id="judulKonfirmasiHapusBuku">
                    Hapus Buku?
                </h4>

                <p class="mb-0" id="pesanKonfirmasiHapusBuku">
                    Apakah kamu yakin ingin menghapus buku ini dari daftar peminjaman?
                </p>

            </div>

            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">

                <button type="button"
                    class="btn btn-outline-secondary px-4"
                    data-bs-dismiss="modal"
                    id="btnBatalHapusBuku">
                    Batal
                </button>

                <button type="button"
                    class="btn app-alert-btn-warning px-4"
                    id="btnKonfirmasiHapusBuku">
                    Ya, Hapus
                </button>

            </div>

        </div>
    </div>
</div>


<!-- Modal Konfirmasi Simpan Peminjaman -->
<div class="modal fade" id="modalKonfirmasiSimpanPeminjaman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content app-alert-content">

            <div class="modal-body px-4 py-4">

                <div class="text-center mb-3">
                    <div class="app-alert-icon app-alert-info mb-3">
                        <i class="bx bx-clipboard"></i>
                    </div>

                    <h4 class="mb-2">Konfirmasi Peminjaman</h4>

                    <p class="text-muted mb-0">
                        Periksa kembali data anggota dan buku sebelum menyimpan transaksi.
                    </p>
                </div>

                <div class="border rounded p-3 mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <small class="text-muted">NISN</small>
                            <div class="fw-semibold" id="konfirmasiNisn">-</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Nama Anggota</small>
                            <div class="fw-semibold" id="konfirmasiNamaAnggota">-</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Kelas</small>
                            <div class="fw-semibold" id="konfirmasiKelas">-</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Daftar Buku</h6>

                    <span class="badge bg-primary" id="konfirmasiJumlahBuku">
                        0 Buku
                    </span>
                </div>

                <div class="table-responsive border rounded">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Barcode</th>
                                <th>Judul Buku</th>
                                <th>Jenis</th>
                                <th>Tingkat</th>
                            </tr>
                        </thead>

                        <tbody id="daftarBukuKonfirmasi">
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada buku.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="modal-footer justify-content-center border-0 pt-0 pb-4">

                <button type="button"
                    class="btn btn-outline-secondary px-4"
                    data-bs-dismiss="modal"
                    id="btnBatalSimpanPeminjaman">
                    Periksa Kembali
                </button>

                <button type="button"
                    class="btn btn-success px-4"
                    id="btnKonfirmasiSimpanPeminjaman">
                    <i class="bx bx-check me-1"></i>
                    Ya, Simpan Peminjaman
                </button>

            </div>

        </div>
    </div>
</div>


<script>
    // Mencari anggota berdasarkan barcode secara otomatis
    let sedangMencariAnggota = false;

    async function cariAnggota() {
        const input = document.getElementById('barcodeAnggota');
        const barcode = input.value.trim();

        if (barcode === '' || sedangMencariAnggota) {
            return;
        }

        sedangMencariAnggota = true;

        try {
            const response = await fetch("{{ route('peminjaman.cariAnggota') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    barcode: barcode
                })
            });

            const result = await response.json();

            if (!result.success) {
                // Mengosongkan data anggota sebelumnya
                window.anggotaId = null;

                document.getElementById('nisn').value = '';
                document.getElementById('namaAnggota').value = '';
                document.getElementById('kelas').value = '';

                // Mengosongkan barcode anggota
                input.value = '';

                // Mengosongkan daftar buku transaksi sebelumnya
                daftarBuku = [];
                tampilkanDaftarBuku();

                // Menampilkan alert
                window.showAppAlert(
                    'error',
                    result.message,
                    'Anggota Tidak Ditemukan'
                );

                // Fokus kembali ke scanner anggota
                input.focus();
                return;
            }

            // Menyimpan ID anggota
            window.anggotaId = result.data.id;

            // Mengisi form anggota secara otomatis
            document.getElementById('nisn').value = result.data.nisn;
            document.getElementById('namaAnggota').value = result.data.nama;
            document.getElementById('kelas').value = result.data.kelas;

            // Mengosongkan input barcode anggota
            input.value = '';

            // Langsung fokus ke barcode buku
            document.getElementById('barcodeBuku').focus();

            // Tidak ada alert berhasil ditemukan

        } catch (error) {
            console.error(error);
            window.showAppAlert(
                'error',
                'Terjadi kesalahan saat mencari anggota.',
                'Terjadi Kesalahan'
            );

        } finally {
            sedangMencariAnggota = false;
        }
    }

    // Tombol cari anggota tetap bisa digunakan
    document.getElementById('btnCariAnggota')
        .addEventListener('click', cariAnggota);

    // Scan barcode anggota otomatis
    const inputBarcodeAnggota = document.getElementById('barcodeAnggota');
    let timerScanAnggota;

    inputBarcodeAnggota.addEventListener('input', function() {
        clearTimeout(timerScanAnggota);

        if (this.value.trim() === '') {
            return;
        }

        // Menunggu scanner selesai memasukkan barcode
        timerScanAnggota = setTimeout(function() {
            cariAnggota();
        }, 100);
    });

    // Enter juga bisa digunakan
    inputBarcodeAnggota.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(timerScanAnggota);
            cariAnggota();
        }
    });

    // Menyimpan daftar buku yang akan dipinjam
    let daftarBuku = [];

    // Menampilkan notifikasi peringatan menggunakan modal utama
    function tampilkanPeringatanBuku(judul, pesan) {
        window.showAppAlert('warning', pesan, judul);

        document.getElementById('barcodeBuku').focus();
    }

    // Mencari buku berdasarkan barcode
    async function cariBuku() {
        const input = document.getElementById('barcodeBuku');
        const barcode = input.value.trim();

        if (barcode === '') {
            return;
        }

        // Barcode langsung dikosongkan agar siap scan ulang
        input.value = '';

        // Memeriksa apakah anggota sudah dipilih
        if (!window.anggotaId) {
            window.showAppAlert(
                'warning',
                'Silakan scan barcode anggota terlebih dahulu.',
                'Anggota Belum Dipilih'
            );

            input.focus();
            return;
        }

        try {
            const response = await fetch("{{ route('peminjaman.cariBuku') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    barcode: barcode,
                    siswa_id: window.anggotaId
                })
            });

            const result = await response.json();

            // Jika buku tidak ditemukan atau tidak bisa dipinjam
            if (!response.ok || !result.success) {
                tampilkanPeringatanBuku(
                    'Buku Tidak Dapat Diproses',
                    result.message || 'Data buku tidak ditemukan.'
                );

                input.focus();
                return;
            }

            // Memeriksa apakah buku sudah pernah discan
            const sudahAda = daftarBuku.some(
                buku => buku.id === result.data.id
            );

            if (sudahAda) {
                tampilkanPeringatanBuku(
                    'Buku Sudah Ditambahkan',
                    'Buku ini sudah masuk dalam daftar peminjaman.'
                );

                input.focus();
                return;
            }

            // Menambahkan buku ke daftar sementara
            daftarBuku.push(result.data);

            // Memperbarui tabel
            tampilkanDaftarBuku();

            // Fokus kembali ke input barcode buku
            input.focus();

        } catch (error) {
            console.error(error);

            tampilkanPeringatanBuku(
                'Terjadi Kesalahan',
                'Terjadi kesalahan saat mencari buku. Silakan coba kembali.'
            );

            input.value = '';
            input.focus();
        }
    }

    // Tombol cari buku
    document.getElementById('btnCariBuku')
        .addEventListener('click', cariBuku);

    // Scan barcode buku otomatis
    const inputBarcodeBuku = document.getElementById('barcodeBuku');
    let timerScanBuku;

    inputBarcodeBuku.addEventListener('input', function() {
        clearTimeout(timerScanBuku);

        const barcode = this.value.trim();

        if (barcode.length === 0) {
            return;
        }

        // Menunggu scanner selesai memasukkan barcode
        timerScanBuku = setTimeout(function() {
            cariBuku();
        }, 100);
    });

    // Tetap bisa menggunakan Enter
    inputBarcodeBuku.addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            clearTimeout(timerScanBuku);
            cariBuku();
        }
    });

    // Menampilkan daftar buku ke tabel
    function tampilkanDaftarBuku() {
        const tbody = document.getElementById('daftarBuku');

        tbody.innerHTML = '';

        if (daftarBuku.length === 0) {
            tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted">
                    Belum ada buku yang dipindai.
                </td>
            </tr>
        `;
            return;
        }

        daftarBuku.forEach((buku, index) => {
            const row = `
            <tr>
                <td>${index + 1}</td>
                <td>${buku.barcode}</td>
                <td>${buku.judul_buku}</td>
                <td>${buku.jenis_peminjaman}</td>
                <td>${buku.tingkat ?? '-'}</td>
                <td>
                    <button type="button"
                        class="btn btn-danger btn-sm"
                        onclick="hapusBuku(${buku.id})">
                        Hapus
                    </button>
                </td>
            </tr>
        `;

            tbody.innerHTML += row;
        });
    }

    // Menghapus buku dari daftar sementara
    let idBukuYangAkanDihapus = null;

    function hapusBuku(id) {
        idBukuYangAkanDihapus = id;

        document.getElementById('pesanKonfirmasiHapusBuku').textContent =
            'Apakah kamu yakin ingin menghapus buku ini dari daftar peminjaman?';

        const modal = document.getElementById('modalKonfirmasiHapusBuku');

        bootstrap.Modal.getOrCreateInstance(modal).show();
    }

    document.getElementById('btnKonfirmasiHapusBuku').addEventListener('click', function() {

        if (idBukuYangAkanDihapus === null) return;

        daftarBuku = daftarBuku.filter(
            buku => buku.id !== idBukuYangAkanDihapus
        );

        tampilkanDaftarBuku();

        idBukuYangAkanDihapus = null;

        const modal = document.getElementById('modalKonfirmasiHapusBuku');

        bootstrap.Modal.getOrCreateInstance(modal).hide();

        document.getElementById('barcodeBuku').focus();
    });

    document.getElementById('btnBatalHapusBuku').addEventListener('click', function() {
        idBukuYangAkanDihapus = null;

        document.getElementById('barcodeBuku').focus();
    });

    document.getElementById('modalKonfirmasiHapusBuku')
        .addEventListener('hidden.bs.modal', function() {
            idBukuYangAkanDihapus = null;

            document.getElementById('barcodeBuku').focus();
        });

    // Memeriksa data sebelum menampilkan konfirmasi simpan
    document.getElementById('btnSimpan').addEventListener('click', function() {

        // Validasi anggota
        if (!window.anggotaId) {
            window.showAppAlert(
                'warning',
                'Silakan scan anggota terlebih dahulu.',
                'Anggota Belum Dipilih'
            );
            return;
        }

        // Validasi buku
        if (daftarBuku.length === 0) {
            window.showAppAlert(
                'warning',
                'Silakan scan minimal satu buku sebelum menyimpan peminjaman.',
                'Buku Belum Ditambahkan'
            );
            return;
        }

        // Mengisi data anggota ke modal konfirmasi
        document.getElementById('konfirmasiNisn').textContent =
            document.getElementById('nisn').value;

        document.getElementById('konfirmasiNamaAnggota').textContent =
            document.getElementById('namaAnggota').value;

        document.getElementById('konfirmasiKelas').textContent =
            document.getElementById('kelas').value;

        // Menampilkan jumlah buku
        document.getElementById('konfirmasiJumlahBuku').textContent =
            daftarBuku.length + ' Buku';

        // Menampilkan daftar buku di modal konfirmasi
        const tbodyKonfirmasi = document.getElementById('daftarBukuKonfirmasi');

        tbodyKonfirmasi.innerHTML = '';

        daftarBuku.forEach((buku, index) => {
            tbodyKonfirmasi.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${buku.barcode}</td>
                <td>${buku.judul_buku}</td>
                <td>${buku.jenis_peminjaman}</td>
                <td>${buku.tingkat ?? '-'}</td>
            </tr>
        `;
        });

        // Menampilkan modal konfirmasi
        const modal = document.getElementById('modalKonfirmasiSimpanPeminjaman');

        bootstrap.Modal.getOrCreateInstance(modal).show();
    });

    // Proses menyimpan transaksi peminjaman ke database
    async function prosesSimpanPeminjaman() {
        const tombolKonfirmasi = document.getElementById('btnKonfirmasiSimpanPeminjaman');

        // Mencegah penyimpanan ganda
        if (tombolKonfirmasi.disabled) {
            return;
        }

        tombolKonfirmasi.disabled = true;
        tombolKonfirmasi.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        try {
            const response = await fetch("{{ route('peminjaman.simpan') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    siswa_id: window.anggotaId,
                    buku: daftarBuku.map(item => item.id)
                })
            });

            const hasil = await response.json();

            // Jika penyimpanan gagal
            if (!response.ok) {
                const modalKonfirmasi = document.getElementById('modalKonfirmasiSimpanPeminjaman');

                bootstrap.Modal.getOrCreateInstance(modalKonfirmasi).hide();

                window.showAppAlert(
                    'error',
                    hasil.message || 'Peminjaman gagal disimpan.',
                    'Peminjaman Gagal'
                );

                return;
            }

            // Menutup modal konfirmasi
            const modalKonfirmasi = document.getElementById('modalKonfirmasiSimpanPeminjaman');

            bootstrap.Modal.getOrCreateInstance(modalKonfirmasi).hide();

            // Menampilkan notifikasi berhasil
            window.showAppAlert(
                'success',
                hasil.message,
                'Peminjaman Berhasil'
            );

            // Mengosongkan data transaksi
            daftarBuku = [];
            window.anggotaId = null;

            document.getElementById('nisn').value = '';
            document.getElementById('namaAnggota').value = '';
            document.getElementById('kelas').value = '';
            document.getElementById('barcodeAnggota').value = '';
            document.getElementById('barcodeBuku').value = '';

            // Memperbarui tabel buku
            tampilkanDaftarBuku();

            // Fokus ke scanner anggota untuk transaksi berikutnya
            document.getElementById('barcodeAnggota').focus();

        } catch (error) {
            console.error(error);

            const modalKonfirmasi = document.getElementById('modalKonfirmasiSimpanPeminjaman');

            bootstrap.Modal.getOrCreateInstance(modalKonfirmasi).hide();

            window.showAppAlert(
                'error',
                'Terjadi kesalahan saat menyimpan peminjaman.',
                'Terjadi Kesalahan'
            );

        } finally {
            // Mengaktifkan kembali tombol konfirmasi
            tombolKonfirmasi.disabled = false;
            tombolKonfirmasi.innerHTML =
                '<i class="bx bx-check me-1"></i> Ya, Simpan Peminjaman';
        }
    }

    // Tombol Ya, Simpan Peminjaman
    document.getElementById('btnKonfirmasiSimpanPeminjaman')
        .addEventListener('click', prosesSimpanPeminjaman);

    // Fokus otomatis ke barcode anggota saat halaman dibuka
    document.getElementById('barcodeAnggota').focus();
</script>
@endsection