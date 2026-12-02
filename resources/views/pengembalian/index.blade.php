@extends('layout.master')

@section('judul', 'Pengembalian Buku')

@section('content')

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('pengembalian.riwayat') }}"
        class="btn btn-primary">
        <i class="bx bx-history me-1"></i>
        Riwayat Pengembalian
    </a>
</div>

<div class="card mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Pengembalian Buku</h5>
    </div>

    <div class="card-body">

        <!-- Scan Anggota -->
        <div class="mb-4">
            <label class="form-label fw-bold">Barcode Anggota</label>

            <div class="input-group">
                <input type="text" id="barcodeAnggota"
                    class="form-control"
                    placeholder="Scan barcode kartu anggota...">

                <button type="button" class="btn btn-primary"
                    id="btnCariAnggota">
                    Cari Anggota
                </button>
            </div>
        </div>

        <!-- Data Anggota -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <label class="form-label">NISN</label>
                <input type="text" id="nisn"
                    class="form-control" readonly>
            </div>

            <div class="col-md-5 mb-3">
                <label class="form-label">Nama Anggota</label>
                <input type="text" id="namaAnggota"
                    class="form-control" readonly>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" id="kelas"
                    class="form-control" readonly>
            </div>
        </div>

        <hr>

        <!-- Scan Buku -->
        <h6 class="fw-bold mb-3">Daftar Buku yang Dipinjam</h6>

        <!-- Scan Barcode Buku -->
        <div class="mb-4">
            <label class="form-label fw-bold">Barcode Buku</label>

            <div class="input-group">
                <input type="text" id="barcodeBuku"
                    class="form-control"
                    placeholder="Scan barcode buku yang dikembalikan...">

                <button type="button" class="btn btn-primary"
                    id="btnCariBuku">
                    Scan Buku
                </button>
            </div>
        </div>

        <!-- Petunjuk Pengembalian Buku -->
        <div class="mb-3">
            <button class="btn btn-outline-info btn-sm"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#keteranganPengembalian"
                aria-expanded="false"
                aria-controls="keteranganPengembalian">

                <i class="bx bx-info-circle me-1"></i>
                Petunjuk Pengembalian Buku (Klik untuk melihat)
            </button>

            <div class="collapse mt-3" id="keteranganPengembalian">
                <div class="alert alert-info mb-0">
                    <h6 class="fw-bold mb-2">
                        Keterangan Status Pengembalian
                    </h6>

                    <ul class="mb-2">
                        <li>
                            <strong>Sesuai:</strong>
                            Buku fisik diterima oleh petugas saat proses pengembalian.
                        </li>

                        <li>
                            <strong>Hilang:</strong>
                            Buku tidak dikembalikan karena dilaporkan hilang oleh anggota.
                        </li>
                    </ul>

                    <hr>

                    <p class="mb-0">
                        <strong>Jika buku hilang:</strong>
                        Petugas dapat melihat barcode buku pada daftar buku yang
                        sedang dipinjam, kemudian memasukkan barcode tersebut
                        pada kolom Barcode Buku untuk memproses pengembalian
                        dengan status Hilang.
                    </p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Barcode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody id="daftarBuku">
                    <tr>
                        <td colspan="5" class="text-center">
                            Silakan scan barcode anggota terlebih dahulu.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-success" id="btnSimpan">
                <i class="bx bx-check-circle me-1"></i>
                Simpan Pengembalian
            </button>
        </div>

    </div>
</div>


<!-- Modal Peringatan Barcode -->
<div class="modal fade" id="modalPeringatanBarcode" tabindex="-1"
    aria-labelledby="judulPeringatanBarcode" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-warning">
                <h5 class="modal-title fw-bold" id="judulPeringatanBarcode">
                    <i class="bx bx-error-circle me-2"></i>
                    Eksemplar Tidak Sesuai
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="pesanPeringatanBarcode"
                    style="white-space: pre-line;">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary"
                    data-bs-dismiss="modal">
                    Mengerti
                </button>
            </div>

        </div>
    </div>
</div>


<!-- Modal Konfirmasi Simpan Pengembalian -->
<div class="modal fade" id="modalKonfirmasiSimpanPengembalian" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content app-alert-content">

            <div class="modal-body px-4 py-4">

                <div class="text-center mb-3">
                    <div class="app-alert-icon app-alert-info mb-3">
                        <i class="bx bx-clipboard"></i>
                    </div>

                    <h4 class="mb-2">Konfirmasi Pengembalian</h4>

                    <p class="text-muted mb-0">
                        Periksa kembali data anggota dan buku sebelum menyimpan pengembalian.
                    </p>
                </div>

                <div class="border rounded p-3 mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <small class="text-muted">NISN</small>
                            <div class="fw-semibold" id="konfirmasiNisnPengembalian">-</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Nama Anggota</small>
                            <div class="fw-semibold" id="konfirmasiNamaPengembalian">-</div>
                        </div>

                        <div class="col-md-4">
                            <small class="text-muted">Kelas</small>
                            <div class="fw-semibold" id="konfirmasiKelasPengembalian">-</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Daftar Buku</h6>

                    <span class="badge bg-primary" id="konfirmasiJumlahBukuPengembalian">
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
                                <th>Tanggal Jatuh Tempo</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>

                        <tbody id="daftarBukuKonfirmasiPengembalian">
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
                    id="btnBatalSimpanPengembalian">
                    Periksa Kembali
                </button>

                <button type="button"
                    class="btn btn-success px-4"
                    id="btnKonfirmasiSimpanPengembalian">
                    <i class="bx bx-check me-1"></i>
                    Ya, Simpan Pengembalian
                </button>

            </div>

        </div>
    </div>
</div>


<script>
    // Menampung seluruh buku yang masih dipinjam
    let daftarBukuDipinjam = [];

    // Menampung buku yang sudah discan untuk dikembalikan
    let daftarPengembalian = [];


    // Menampilkan modal peringatan barcode
    function tampilkanModalPeringatan(pesan) {
        document.getElementById('pesanPeringatanBarcode').textContent = pesan;

        const modalElement = document.getElementById('modalPeringatanBarcode');
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        modal.show();
    }

    // Mencari buku berdasarkan barcode
    function cariBuku() {
        const inputBarcode = document.getElementById('barcodeBuku');
        const barcode = inputBarcode.value.trim();

        if (!window.anggotaId) {
            window.showAppAlert(
                'warning',
                'Scan barcode anggota terlebih dahulu.',
                'Anggota Belum Dipilih'
            );
            document.getElementById('barcodeAnggota').focus();
            return;
        }

        if (!barcode) {
            window.showAppAlert(
                'warning',
                'Silakan scan barcode buku.',
                'Barcode Buku Kosong'
            );
            return;
        }

        fetch("{{ route('pengembalian.cariBuku') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    siswa_id: window.anggotaId,
                    barcode: barcode
                })
            })
            .then(response => response.json())
            .then(result => {

                if (!result.success) {
                    tampilkanModalPeringatan(result.message);
                    inputBarcode.value = '';
                    inputBarcode.focus();
                    return;
                }

                // Mencocokkan barcode dengan daftar pinjaman anggota
                const indexBuku = daftarBukuDipinjam.findIndex(
                    item => String(item.barcode).trim() === String(result.data.barcode).trim()
                );

                // Memastikan buku memang sedang dipinjam oleh anggota tersebut
                if (indexBuku === -1) {
                    tampilkanModalPeringatan(
                        'Buku tidak ditemukan dalam daftar pinjaman anggota ini.'
                    );

                    inputBarcode.value = '';
                    inputBarcode.focus();
                    return;
                }

                // Mencegah barcode yang sama dipindai dua kali
                if (daftarBukuDipinjam[indexBuku].sudah_discanned) {
                    window.showAppAlert(
                        'warning',
                        'Buku ini sudah masuk daftar pengembalian.',
                        'Buku Sudah Dipindai'
                    );

                    inputBarcode.value = '';
                    inputBarcode.focus();
                    return;
                }

                // Menandai buku sudah dipindai
                daftarBukuDipinjam[indexBuku].sudah_discanned = true;
                daftarBukuDipinjam[indexBuku].status_pengembalian = 'sesuai';

                // Memasukkan buku ke daftar yang akan dikembalikan
                daftarPengembalian.push({
                    ...result.data,
                    status_pengembalian: 'sesuai'
                });

                // Menampilkan daftar buku
                tampilkanDaftarPengembalian();

                // Mengosongkan input dan kembali fokus
                inputBarcode.value = '';
                inputBarcode.focus();

            })
            .catch(error => {
                console.error(error);

                window.showAppAlert(
                    'error',
                    'Terjadi kesalahan saat mencari buku.',
                    'Gagal Mencari Buku'
                );

                inputBarcode.value = '';
                inputBarcode.focus();
            });
    }


    function tampilkanDaftarPengembalian() {
        const tbody = document.getElementById('daftarBuku');

        tbody.innerHTML = '';

        if (daftarBukuDipinjam.length === 0) {
            tbody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center">
                    Anggota tidak memiliki buku yang sedang dipinjam.
                </td>
            </tr>
        `;
            return;
        }

        daftarBukuDipinjam.forEach((item, index) => {
            let statusHTML = '';

            if (item.sudah_discanned) {
                statusHTML = `
                <select class="form-select"
                    onchange="ubahKondisiPengembalian(${index}, this.value)">
                    <option value="sesuai"
                        ${item.status_pengembalian === 'sesuai' ? 'selected' : ''}>
                        Sesuai
                    </option>

                    <option value="hilang"
                        ${item.status_pengembalian === 'hilang' ? 'selected' : ''}>
                        Hilang
                    </option>
                </select>
            `;
            } else {
                statusHTML = `
                <span class="badge bg-warning">
                    Belum Di-scan
                </span>
            `;
            }

            tbody.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.barcode}</td>
                <td>${item.judul_buku}</td>
                <td>${item.tanggal_jatuh_tempo}</td>
                <td>${statusHTML}</td>
            </tr>
        `;
        });
    }


    // Mengubah kondisi buku
    function ubahKondisiPengembalian(index, kondisi) {
        const buku = daftarBukuDipinjam[index];

        // Ubah kondisi buku pada daftar seluruh pinjaman
        buku.status_pengembalian = kondisi;

        // Sinkronkan kondisi berdasarkan barcode
        const indexScan = daftarPengembalian.findIndex(
            item => String(item.barcode).trim() === String(buku.barcode).trim()
        );

        if (indexScan !== -1) {
            daftarPengembalian[indexScan].status_pengembalian = kondisi;
        }
    }


    // Tombol cari buku (tetap bisa digunakan manual)
    document.getElementById('btnCariBuku')
        .addEventListener('click', function() {
            clearTimeout(timerCariBuku);
            cariBuku();
        });

    // Scan barcode buku otomatis
    let timerCariBuku;

    document.getElementById('barcodeBuku')
        .addEventListener('input', function() {
            clearTimeout(timerCariBuku);

            const barcode = this.value.trim();

            if (barcode.length > 0) {
                timerCariBuku = setTimeout(cariBuku, 300);
            }
        });

    // Enter setelah scan juga langsung mencari
    document.getElementById('barcodeBuku')
        .addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(timerCariBuku);
                cariBuku();
            }
        });


    // Mencari anggota berdasarkan barcode secara otomatis
    let timerCariAnggota;
    let sedangMencariAnggota = false;

    async function cariAnggota() {
        const inputBarcode = document.getElementById('barcodeAnggota');
        const barcode = inputBarcode.value.trim();

        if (!barcode || sedangMencariAnggota) {
            return;
        }

        sedangMencariAnggota = true;

        try {
            const response = await fetch("{{ route('pengembalian.cariAnggota') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    barcode: barcode
                })
            });

            const result = await response.json();

            if (!result.success) {
                window.showAppAlert(
                    'warning',
                    result.message,
                    'Anggota Tidak Ditemukan'
                );
                inputBarcode.value = '';
                inputBarcode.focus();
                return;
            }

            // Jika anggota berganti, kosongkan daftar scan sebelumnya
            if (window.anggotaId && window.anggotaId !== result.data.id) {
                daftarPengembalian = [];
            }

            // Menampilkan data anggota
            window.anggotaId = result.data.id;
            document.getElementById('nisn').value = result.data.nisn;
            document.getElementById('namaAnggota').value = result.data.nama;
            document.getElementById('kelas').value = result.data.kelas;

            // Simpan seluruh buku yang masih dipinjam
            daftarBukuDipinjam = result.buku.map(item => ({
                ...item,
                sudah_discanned: false,
                status_pengembalian: 'sesuai'
            }));

            // Kosongkan daftar buku yang sudah discan sebelumnya
            daftarPengembalian = [];

            // Tampilkan seluruh buku pinjaman
            tampilkanDaftarPengembalian();

            // Kosongkan input barcode anggota
            inputBarcode.value = '';

            // Otomatis pindah ke scan barcode buku
            document.getElementById('barcodeBuku').focus();

        } catch (error) {
            console.error(error);
            window.showAppAlert(
                'error',
                'Terjadi kesalahan saat mencari anggota.',
                'Gagal Mencari Anggota'
            );
        } finally {
            sedangMencariAnggota = false;
        }
    }


    // Menampilkan buku
    function tampilkanDaftarBuku(buku) {
        const tbody = document.getElementById('daftarBuku');

        tbody.innerHTML = '';

        if (buku.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center">
                        Anggota tidak memiliki buku yang sedang dipinjam.
                    </td>
                </tr>
            `;
            return;
        }

        buku.forEach((item, index) => {
            tbody.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.barcode}</td>
                    <td>${item.judul_buku}</td>
                    <td>${item.tanggal_jatuh_tempo}</td>
                    <td>
                        <span class="badge bg-warning">Dipinjam</span>
                    </td>
                </tr>
            `;
        });
    }

    // Tombol cari anggota (tetap bisa digunakan manual)
    document.getElementById('btnCariAnggota')
        .addEventListener('click', function() {
            clearTimeout(timerCariAnggota);
            cariAnggota();
        });

    // Scan barcode anggota otomatis
    document.getElementById('barcodeAnggota')
        .addEventListener('input', function() {
            clearTimeout(timerCariAnggota);

            const barcode = this.value.trim();

            if (barcode.length > 0) {
                timerCariAnggota = setTimeout(cariAnggota, 300);
            }
        });

    // Enter setelah scan juga langsung mencari
    document.getElementById('barcodeAnggota')
        .addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(timerCariAnggota);
                cariAnggota();
            }
        });

    // Menampilkan konfirmasi sebelum menyimpan pengembalian
    document.getElementById('btnSimpan').addEventListener('click', function() {

        if (!window.anggotaId) {
            window.showAppAlert(
                'warning',
                'Silakan scan anggota terlebih dahulu.',
                'Anggota Belum Dipilih'
            );
            return;
        }

        if (daftarPengembalian.length === 0) {
            window.showAppAlert(
                'warning',
                'Belum ada buku yang discan.',
                'Daftar Buku Kosong'
            );
            return;
        }

        // Mengisi data anggota ke modal konfirmasi
        document.getElementById('konfirmasiNisnPengembalian').textContent =
            document.getElementById('nisn').value;

        document.getElementById('konfirmasiNamaPengembalian').textContent =
            document.getElementById('namaAnggota').value;

        document.getElementById('konfirmasiKelasPengembalian').textContent =
            document.getElementById('kelas').value;

        // Menampilkan jumlah buku
        document.getElementById('konfirmasiJumlahBukuPengembalian').textContent =
            daftarPengembalian.length + ' Buku';


        // Menampilkan daftar buku di modal konfirmasi
        const tbodyKonfirmasi = document.getElementById('daftarBukuKonfirmasiPengembalian');

        tbodyKonfirmasi.innerHTML = '';

        daftarPengembalian.forEach((item, index) => {
            const kondisiLabel = item.status_pengembalian === 'hilang' ?
                '<span class="badge bg-danger">Hilang</span>' :
                '<span class="badge bg-success">Sesuai</span>';

            tbodyKonfirmasi.innerHTML += `
        <tr>
            <td>${index + 1}</td>
            <td>${item.barcode}</td>
            <td>${item.judul_buku}</td>
            <td>${item.tanggal_jatuh_tempo}</td>
            <td>${kondisiLabel}</td>
        </tr>
    `;
        });

        // Menampilkan modal konfirmasi
        const modal = document.getElementById('modalKonfirmasiSimpanPengembalian');

        bootstrap.Modal.getOrCreateInstance(modal).show();
    });


    // Proses menyimpan transaksi pengembalian ke database
    async function prosesSimpanPengembalian() {
        const tombolKonfirmasi = document.getElementById('btnKonfirmasiSimpanPengembalian');

        // Mencegah penyimpanan ganda
        if (tombolKonfirmasi.disabled) {
            return;
        }

        tombolKonfirmasi.disabled = true;
        tombolKonfirmasi.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        try {
            const response = await fetch("{{ route('pengembalian.simpan') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    siswa_id: window.anggotaId,
                    buku: daftarPengembalian.map(item => ({
                        id: item.id,
                        status_pengembalian: item.status_pengembalian
                    }))
                })
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('modalKonfirmasiSimpanPengembalian')
                ).hide();

                window.showAppAlert(
                    'error',
                    result.message || 'Pengembalian gagal disimpan.',
                    'Pengembalian Gagal'
                );
                return;
            }

            // Menutup modal konfirmasi
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalKonfirmasiSimpanPengembalian')
            ).hide();

            window.showAppAlert(
                'success',
                result.message,
                'Pengembalian Berhasil'
            );

            // Mengosongkan data setelah berhasil
            daftarPengembalian = [];
            daftarBukuDipinjam = [];
            window.anggotaId = null;

            document.getElementById('barcodeAnggota').value = '';
            document.getElementById('barcodeBuku').value = '';
            document.getElementById('nisn').value = '';
            document.getElementById('namaAnggota').value = '';
            document.getElementById('kelas').value = '';

            document.getElementById('daftarBuku').innerHTML = `
            <tr>
                <td colspan="5" class="text-center">
                    Silakan scan barcode anggota terlebih dahulu.
                </td>
            </tr>
        `;

            document.getElementById('barcodeAnggota').focus();

        } catch (error) {
            console.error(error);

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalKonfirmasiSimpanPengembalian')
            ).hide();

            window.showAppAlert(
                'error',
                'Terjadi kesalahan saat menyimpan pengembalian.',
                'Gagal Menyimpan Pengembalian'
            );

        } finally {
            tombolKonfirmasi.disabled = false;
            tombolKonfirmasi.innerHTML =
                '<i class="bx bx-check me-1"></i> Ya, Simpan Pengembalian';
        }
    }
    // Tombol Ya, Simpan Pengembalian
    document.getElementById('btnKonfirmasiSimpanPengembalian')
        .addEventListener('click', prosesSimpanPengembalian);
</script>

<style>
    #modalPeringatanBarcode .btn-close {
        position: absolute !important;
        top: 50% !important;
        right: 15px !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        padding: 10px !important;
        width: 1em !important;
        height: 1em !important;
        opacity: 0.8;
    }

    #modalPeringatanBarcode .modal-header {
        position: relative;
        padding-right: 50px !important;
    }
</style>
@endsection