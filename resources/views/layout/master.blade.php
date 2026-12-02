<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{asset('/vendor/fonts/boxicons.css') }}/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- agar JS mengirim permintaan POST dengan token CSRF Laravel -->

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>@yield('judul', 'Sistem Informasi Perpustakaan')</title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com'" />
  <link rel="preconnect" href="https://fonts.gstatic.com'" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
    rel="stylesheet" />

  <!-- Icons. Uncomment required icon fonts -->
  <link rel="stylesheet" href="{{asset('/vendor/fonts/boxicons.css')}}" />



  <!-- Core CSS -->
  <link rel="stylesheet" href="{{asset('/vendor/css/core.css') }}" class="template-customizer-core-css" />
  <link rel="stylesheet" href="{{asset('/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="{{asset('/css/demo.css')}}" /> <!-- ini copy  lalu paste disebelah bootstrap -->
  <link rel="stylesheet" href="{{asset('/css/dataTables.bootstrap5.min.css')}}" />

  <!-- Tempat CSS HALAMAN app-brand-link -->
  @stack('styles')

  <style>
    /* SIDEBAR BIRU NAVY */
    #layout-menu {
      background: #173B68 !important;
      color: #ffffff;
    }

    #layout-menu .app-brand {
      background: #173B68 !important;
    }

    #layout-menu .app-brand-text {
      color: #ffffff !important;
      font-size: 18px !important;
      font-weight: 700;
    }

    /* Hilangkan bayangan putih saat sidebar di-scroll */
    #layout-menu .menu-inner-shadow {
      display: none !important;
      opacity: 0 !important;
      background: transparent !important;
      box-shadow: none !important;
    }

    /* Pastikan seluruh area sidebar tetap biru */
    #layout-menu,
    #layout-menu .menu-inner,
    #layout-menu .menu-inner>.menu-item,
    #layout-menu .menu-inner>.menu-header {
      background-color: #173B68 !important;
    }

    /* Hilangkan lapisan putih dan bayangan bawaan */
    #layout-menu::before,
    #layout-menu::after,
    #layout-menu .app-brand::before,
    #layout-menu .app-brand::after {
      background-color: #173B68 !important;
      box-shadow: none !important;
    }

    #layout-menu .app-brand {
      position: relative;
      z-index: 2;
      box-shadow: none !important;
    }

    /* Tulisan kategori sidebar */
    #layout-menu .menu-header-text {
      color: #a9c4e8 !important;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .7px;
    }

    /* Tulisan menu dan ikon */
    #layout-menu .menu-link,
    #layout-menu .menu-link .menu-icon {
      color: #e2ecf8 !important;
    }

    #layout-menu .menu-link {
      margin: 4px 10px;
      border-radius: 8px;
      transition: background .2s ease;
    }

    /* Hover */
    #layout-menu .menu-link:hover {
      background: #285486 !important;
      color: #ffffff !important;
    }

    #layout-menu .menu-link:hover .menu-icon {
      color: #ffffff !important;
    }

    /* Menu aktif: latar biru terang, tulisan putih */
    #layout-menu .menu-item.active>.menu-link {
      background: #3979c5 !important;
      color: #ffffff !important;
      box-shadow: 0 3px 8px rgba(0, 0, 0, .15);
    }

    #layout-menu .menu-item.active>.menu-link .menu-icon {
      color: #ffffff !important;
    }

    /* FOOTER RATA TENGAH */
    .content-footer .container-xxl {
      justify-content: center !important;
      text-align: center;
    }

    .content-footer .mb-2 {
      width: 100%;
      text-align: center;
    }

    /* Area utama */
    .content-wrapper {
      background: #f4f7fc;
    }

    /* Kategori sidebar bisa diklik */
    #layout-menu .menu-toggle-header {
      cursor: pointer;
      padding-top: 12px;
      padding-bottom: 12px;
      user-select: none;
    }

    #layout-menu .menu-toggle-header:hover .menu-header-text {
      color: #ffffff !important;
    }

    #layout-menu .menu-toggle-header .toggle-arrow {
      float: right;
      transition: transform .2s ease;
    }

    #layout-menu .menu-toggle-header.collapsed .toggle-arrow {
      transform: rotate(-90deg);
    }

    /* TOPBAR PERPUSBARCODE */
    #layout-navbar {
      background: #ffffff !important;
      border: 1px solid #edf1f7;
      border-radius: 14px !important;
      min-height: 64px;
      padding: 10px 22px;
      box-shadow: 0 4px 18px rgba(23, 59, 104, .06);
      margin-bottom: 22px;
    }

    /* Area profil kanan */
    .navbar-profile {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .navbar-profile-info {
      text-align: right;
      line-height: 1.4;
    }

    .navbar-profile-name {
      display: block;
      color: #173B68;
      font-size: 13px;
      font-weight: 700;
    }

    .navbar-profile-role {
      display: inline-block;
      margin-top: 3px;
      padding: 2px 8px;
      border-radius: 20px;
      background: #eaf2ff;
      color: #2457A7;
      font-size: 10px;
      font-weight: 700;
    }

    /* Foto profil */
    .navbar-profile-avatar {
      width: 42px;
      height: 42px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #e4edfa;
      box-shadow: 0 2px 6px rgba(23, 59, 104, .12);
    }

    /* Tombol dropdown profil */
    .navbar-profile-toggle {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 4px !important;
      border-radius: 12px;
      transition: background .2s ease;
    }

    .navbar-profile-toggle:hover {
      background: #f1f5fb;
    }

    .navbar-profile-toggle::after {
      color: #71839b;
    }

    /* Dropdown */
    .dropdown-menu-profile {
      min-width: 235px;
      padding: 8px;
      margin-top: 12px !important;
      border: 1px solid #edf1f7;
      border-radius: 14px;
      box-shadow: 0 10px 30px rgba(23, 59, 104, .12);
    }

    .dropdown-profile-header {
      padding: 12px;
      margin-bottom: 5px;
      background: #f3f7fd;
      border-radius: 10px;
    }

    .dropdown-menu-profile .dropdown-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      border-radius: 8px;
      color: #52657d;
      font-size: 13px;
    }

    .dropdown-menu-profile .dropdown-item i {
      font-size: 18px;
    }

    .dropdown-menu-profile .dropdown-item:hover {
      background: #edf4ff;
      color: #2457A7;
    }

    .dropdown-menu-profile .logout-item {
      color: #dc3545;
    }

    .dropdown-menu-profile .logout-item:hover {
      background: #fff0f0;
      color: #c82333;
    }

    /* Tombol sidebar untuk layar kecil */
    #layout-navbar .navbar-toggler-icon-custom {
      color: #2457A7;
      font-size: 24px;
    }

    @media (max-width: 575.98px) {
      #layout-navbar {
        padding: 8px 12px;
        margin-bottom: 15px;
      }

      .navbar-profile {
        gap: 6px;
      }

      .navbar-profile-avatar {
        width: 36px;
        height: 36px;
      }

      .navbar-profile-name {
        font-size: 12px;
      }

      body,
      button,
      input,
      select,
      textarea {
        font-family: 'Poppins', sans-serif !important;
      }

      h1,
      h2,
      h3,
      h4,
      h5,
      h6 {
        font-family: 'Poppins', sans-serif !important;
        font-weight: 600;
      }
    }

    /* Perbaikan tombol X pada semua modal */
    .modal .modal-header {
      position: relative;
      padding-right: 50px !important;
    }

    .modal .modal-header .btn-close {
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

    /* ===== NAVBAR TOGGLE SIDEBAR ===== */
    #sidebarToggle {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      min-width: 40px;
      border-radius: 10px;
      color: #2457A7 !important;
      background: #edf4ff;
      transition: all 0.2s ease;
    }

    #sidebarToggle:hover {
      background: #dceaff;
      transform: scale(1.04);
    }

    /* ===== TANGGAL DAN JAM NAVBAR ===== */
    .navbar-datetime {
      display: flex;
      flex-direction: column;
      justify-content: center;
      line-height: 1.5;
      padding-left: 4px;
    }

    .navbar-date {
      font-size: 12px;
      color: #71839b;
      font-weight: 500;
    }

    .navbar-clock {
      font-size: 17px;
      color: #173B68;
      font-weight: 800;
      letter-spacing: 0.5px;
    }

    /* Navbar responsive */
    #layout-navbar {
      display: flex;
      justify-content: space-between;
      gap: 12px;
    }

    #navbar-collapse {
      flex-shrink: 0;
    }

    @media (max-width: 575.98px) {
      .navbar-date {
        font-size: 10px;
      }

      .navbar-clock {
        font-size: 14px;
      }

      #sidebarToggle {
        width: 35px;
        height: 35px;
        min-width: 35px;
      }

      #layout-navbar {
        gap: 5px;
      }
    }

    /* ===== FIX POSISI NAVBAR ===== */
    #layout-navbar {
      display: flex !important;
      align-items: center !important;
      justify-content: space-between !important;
      flex-wrap: nowrap !important;
    }

    /* Area tombol sidebar dan waktu */
    #layout-navbar>div:first-child {
      width: auto !important;
      flex: 0 0 auto !important;
      flex-shrink: 0 !important;
    }

    /* Tanggal jangan sampai turun baris */
    .navbar-datetime {
      white-space: nowrap !important;
      flex-shrink: 0 !important;
    }

    /* Jam tetap satu baris */
    .navbar-clock {
      white-space: nowrap !important;
    }

    /* Area profil tetap di kanan */
    #navbar-collapse {
      width: auto !important;
      flex: 0 0 auto !important;
      margin-left: auto !important;
      flex-shrink: 0 !important;
    }

    /* Profil jangan terpotong */
    .navbar-profile {
      flex-shrink: 0 !important;
      white-space: nowrap !important;
    }

    /* ===== MODAL ALERT PUSAT ===== */
    .app-alert-content {
      border: none;
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 18px 55px rgba(23, 59, 104, 0.18);
    }

    .app-alert-icon {
      width: 92px;
      height: 92px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 48px;
      transition: all 0.3s ease;
    }

    .app-alert-content h4 {
      color: #173B68;
      font-size: 23px;
    }

    .app-alert-content p {
      font-size: 14px;
      line-height: 1.7;
      overflow-wrap: anywhere;
    }

    /* SUCCESS */
    .app-alert-success {
      background: #e8f8ef;
      color: #198754;
    }

    /* ERROR */
    .app-alert-error {
      background: #fdebec;
      color: #dc3545;
    }

    /* WARNING */
    .app-alert-warning {
      background: #fff4df;
      color: #f59e0b;
    }

    /* INFO */
    .app-alert-info {
      background: #e8f3ff;
      color: #0d6efd;
    }

    /* Warna tombol sesuai alert */
    .app-alert-btn-success {
      background: #198754;
      border-color: #198754;
    }

    .app-alert-btn-error {
      background: #dc3545;
      border-color: #dc3545;
    }

    .app-alert-btn-warning {
      background: #f59e0b;
      border-color: #f59e0b;
    }

    .app-alert-btn-info {
      background: #0d6efd;
      border-color: #0d6efd;
    }

    /* Animasi ikon */
    @keyframes appAlertPop {
      0% {
        transform: scale(0.5);
        opacity: 0;
      }

      70% {
        transform: scale(1.08);
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .app-alert-icon.show-animation {
      animation: appAlertPop 0.4s ease;
    }

    #appAlertButton {
      color: #ffffff !important;
    }

    .app-brand.demo {
      justify-content: flex-start !important;
    }

    .app-brand-link {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 8px;
      text-decoration: none;
      padding: 0 !important;
      margin-left: -15px !important;
    }

    .app-brand-logo {
      width: 80px;
      height: 80px;
      object-fit: contain;
    }

    .app-brand-text {
      font-size: 18px;
      color: #ffffff;
    }
  </style>

  <!-- Google Font: Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{asset('/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />

  <link rel="stylesheet" href="{{asset('/vendor/libs/apex-charts/apex-charts.css')}}" />

  <!-- Page CSS -->

  <!-- Helpers -->
  <script src="{{asset('/vendor/js/helpers.js')}}"></script>

  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js')}} in the <head> section -->
  <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
  <script src="{{asset('/js/config.js')}}"></script>
</head>

<body>
  <!-- Layout wrapper -->
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <!-- Menu -->


      <!-- Sidebar Master Perpustakaan -->
      <aside id="layout-menu"
        class="layout-menu menu-vertical menu bg-menu-theme">

        <!-- Logo dan nama aplikasi -->
        <div class="app-brand demo">
          <a href="{{ route('dashboard') }}" class="app-brand-link">
            <img src="{{ asset('img/logo.png') }}"
              alt="Logo PerpusBarcode"
              class="app-brand-logo">

            <span class="app-brand-text fw-bold">
              PerpusBarcode
            </span>
          </a>

          <a href="javascript:void(0);"
            class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
          </a>
        </div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">

          <!-- Menu Utama -->
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Menu Utama</span>
          </li>

          <li class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-home-circle"></i>
              <div>Dashboard</div>
            </a>
          </li>

          <!-- Pengelolaan Perpustakaan -->
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Pengelolaan Perpustakaan</span>
          </li>

          <li class="menu-item {{ request()->is('anggota*') ? 'active' : '' }}">
            <a href="{{ route('anggota.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-group"></i>
              <div>Data Anggota</div>
            </a>
          </li>

          @if(Auth::user()->role === 'admin')

          <li class="menu-item {{ request()->is('kelas*') ? 'active' : '' }}">
            <a href="{{ route('kelas.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-building"></i>
              <div>Data Kelas</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('tahun_ajaran*') ? 'active' : '' }}">
            <a href="{{ route('tahun_ajaran.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-calendar"></i>
              <div>Tahun Ajaran</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('buku*') ? 'active' : '' }}">
            <a href="{{ route('buku.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-book"></i>
              <div>Data Buku</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('eksemplar*') ? 'active' : '' }}">
            <a href="{{ route('eksemplar.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-barcode"></i>
              <div>Eksemplar Buku</div>
            </a>
          </li>

          

          @endif

          <!-- Transaksi -->
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Transaksi</span>
          </li>

          <li class="menu-item {{ request()->is('peminjaman*') ? 'active' : '' }}">
            <a href="{{ url('/peminjaman') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-transfer"></i>
              <div>Peminjaman</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('pengembalian*') ? 'active' : '' }}">
            <a href="{{ url('/pengembalian') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-book-reader"></i>
              <div>Pengembalian</div>
            </a>
          </li>

          <!-- Laporan -->
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Laporan</span>
          </li>

          <li class="menu-item {{ request()->is('laporan*') ? 'active' : '' }}">
            <a href="{{ route('laporan.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-file"></i>
              <div>Data Laporan</div>
            </a>
          </li>

          @if(Auth::user()->role === 'admin')

          <!-- Administrasi Master -->
          <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Administrasi</span>
          </li>

          <li class="menu-item {{ request()->is('users*') ? 'active' : '' }}">
            <a href="{{ route('users.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-user"></i>
              <div>Data Pengguna</div>
            </a>
          </li>

          <li class="menu-item {{ request()->is('log-activities*') ? 'active' : '' }}">
            <a href="{{ route('log_activities.index') }}" class="menu-link">
              <i class="menu-icon tf-icons bx bx-history"></i>
              <div>Log Activity</div>
            </a>
          </li>
          @endif

        </ul>
      </aside>

      <!-- / Menu -->

      <!-- Layout container -->
      <div class="layout-page">
        <!-- Navbar -->


        <!-- TOPBAR PERPUSBARCODE -->
        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
          id="layout-navbar">

          <!-- Kiri: tombol sidebar + waktu -->
          <div class="d-flex align-items-center gap-3 w-100">

            <!-- Tombol buka/tutup sidebar -->
            <a href="javascript:void(0);"
              class="layout-menu-toggle menu-link text-large"
              id="sidebarToggle"
              aria-label="Buka atau tutup sidebar">
              <i class="bx bx-menu bx-sm"></i>
            </a>

            <!-- Hari, tanggal, dan jam -->
            <div class="navbar-datetime">
              <div class="navbar-date" id="navbarDate">
                Memuat tanggal...
              </div>

              <div class="navbar-clock" id="navbarClock">
                00:00:00 WIB
              </div>
            </div>

          </div>

          <!-- Area kanan -->
          <div class="navbar-nav-right d-flex align-items-center"
            id="navbar-collapse">

            <ul class="navbar-nav flex-row align-items-center ms-auto">

              <!-- Dropdown Profil -->
              <li class="nav-item navbar-dropdown dropdown dropdown-user">

                <a class="nav-link dropdown-toggle hide-arrow navbar-profile-toggle"
                  href="javascript:void(0);"
                  data-bs-toggle="dropdown"
                  aria-expanded="false">

                  <div class="navbar-profile">
                    <div class="navbar-profile-info d-none d-sm-block">
                      <span class="navbar-profile-name">
                        {{ Auth::user()?->name ?? 'Pengguna' }}
                      </span>

                      <span class="navbar-profile-role">
                        {{ ucfirst(Auth::user()?->role ?? 'Pengguna') }}
                      </span>
                    </div>

                    <img
                      src="{{ asset('/img/logo-smp.png') }}"
                      alt="Foto profil"
                      class="navbar-profile-avatar">
                  </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">

                  <!-- Identitas pengguna -->
                  <li>
                    <div class="dropdown-profile-header">
                      <div class="d-flex align-items-center gap-3">
                        <img
                          src="{{ asset('/img/logo-smp.png') }}"
                          alt="Foto profil"
                          class="navbar-profile-avatar">

                        <div>
                          <span class="d-block fw-semibold"
                            style="color:#173B68;">
                            {{ Auth::user()?->name ?? 'Pengguna' }}
                          </span>

                          <small class="text-muted">
                            {{ ucfirst(Auth::user()?->role ?? 'Pengguna') }}
                          </small>
                        </div>
                      </div>
                    </div>
                  </li>

                  <li>
                    <a class="dropdown-item" href="javascript:void(0);">
                      <i class="bx bx-user-circle"></i>
                      <span>Profil Saya</span>
                    </a>
                  </li>

                  <li>
                    <a class="dropdown-item" href="javascript:void(0);">
                      <i class="bx bx-cog"></i>
                      <span>Pengaturan</span>
                    </a>
                  </li>

                  <li>
                    <hr class="dropdown-divider">
                  </li>

                  <!-- Logout -->
                  <li>
                    <form action="{{ route('logout') }}" method="POST">
                      @csrf

                      <button type="submit" class="dropdown-item logout-item">
                        <i class="bx bx-log-out"></i>
                        <span>Keluar dari akun</span>
                      </button>
                    </form>
                  </li>

                </ul>
              </li>

            </ul>
          </div>
        </nav>
        <!-- / TOPBAR PERPUSBARCODE -->


        <!-- / Navbar -->

        <!-- Content wrapper -->
        <div class="content-wrapper">
          <!-- Content -->
          <div class="container-xxl flex-grow-1 container-p-y">

            {{-- ALERT SUCCESS --}}
            @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong>Sukses!</strong> {{ $message }}
              <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
              </button>
            </div>
            @endif

            <div class="modal fade" id="appAlertModal" tabindex="-1"
              aria-labelledby="appAlertTitle" aria-hidden="true">

              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content app-alert-content">

                  <div class="modal-body text-center p-4 p-md-5">

                    <div id="appAlertIcon" class="app-alert-icon">
                      <i class="bx bx-check"></i>
                    </div>

                    <h4 id="appAlertTitle" class="fw-bold mb-2">
                      Berhasil!
                    </h4>

                    <p id="appAlertMessage" class="mb-4 text-muted">
                      Proses berhasil dilakukan.
                    </p>

                    <button type="button"
                      class="btn btn-primary px-4"
                      data-bs-dismiss="modal"
                      id="appAlertButton">
                      Mengerti
                    </button>

                  </div>

                </div>
              </div>
            </div>

            @yield('content')
          </div>

          <!-- / Content -->

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl py-2">
              <div class="mb-2">
                © {{ date('Y') }} Sistem Informasi Perpustakaan Berbasis Barcode
              </div>
            </div>
          </footer>
          <!-- / Footer -->

          <div class="content-backdrop fade"></div>
        </div>
        <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>
  <!-- / Layout wrapper -->

  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js')}} -->
  <script src="{{asset('/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{asset('/vendor/js/bootstrap.js')}}"></script>
  <script src="{{asset('/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

  <script src="{{asset('/vendor/js/menu.js')}}"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->
  <script src="{{asset('/vendor/libs/apex-charts/apexcharts.js') }}"></script>


  <!-- Main JS -->
  <script src="{{asset('/js/main.js')}}"></script>
  <script src="{{asset('/js/jquery.dataTables.min.js') }}"></script>
  <script src="{{asset('/js/dataTables.bootstrap5.min.js') }}"></script>

  <!-- 2. jQuery & DataTables Core JS (Sudah terpasang sebelumnya) -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

  <!-- 3. DataTables Buttons Core JS -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>

  <!-- 4. Library Dependensi Ekspor Excel (JSZip) & PDF (pdfmake) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

  <!-- 5. Library Tombol Fitur HTML5 Export (Excel, CSV, PDF, Copy, Print) -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>


  <!-- Page JS -->
  <script src="{{asset('/js/dashboards-analytics.js')}}"></script>

  <!-- Place this tag in your head or just before your close body tag. -->
  <script async defer src="https://buttons.github.io/buttons.js')}}"></script>

  <script>
    function updateNavbarDateTime() {
      const now = new Date();

      const tanggal = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        weekday: 'long',
        day: '2-digit',
        month: 'long',
        year: 'numeric'
      }).format(now);

      const jam = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jakarta',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hourCycle: 'h23'
      }).format(now);

      const dateElement = document.getElementById('navbarDate');
      const clockElement = document.getElementById('navbarClock');

      if (dateElement) {
        dateElement.textContent = tanggal;
      }

      if (clockElement) {
        clockElement.textContent = jam + ' WIB';
      }
    }

    updateNavbarDateTime();
    setInterval(updateNavbarDateTime, 1000);
  </script>

  <script>
    // ===== SISTEM ALERT PUSAT PERPUSBARCODE =====

    window.showAppAlert = function(type, message, title = null) {
      const modalElement = document.getElementById('appAlertModal');

      if (!modalElement) return;

      const alertConfig = {
        success: {
          title: 'Berhasil!',
          icon: 'bx-check',
          class: 'app-alert-success',
          button: 'app-alert-btn-success'
        },
        error: {
          title: 'Gagal!',
          icon: 'bx-x',
          class: 'app-alert-error',
          button: 'app-alert-btn-error'
        },
        warning: {
          title: 'Perhatian!',
          icon: 'bx-error',
          class: 'app-alert-warning',
          button: 'app-alert-btn-warning'
        },
        info: {
          title: 'Informasi',
          icon: 'bx-info-circle',
          class: 'app-alert-info',
          button: 'app-alert-btn-info'
        }
      };

      const config = alertConfig[type] || alertConfig.info;

      const iconElement = document.getElementById('appAlertIcon');
      const titleElement = document.getElementById('appAlertTitle');
      const messageElement = document.getElementById('appAlertMessage');
      const buttonElement = document.getElementById('appAlertButton');

      // Atur ikon
      iconElement.className = 'app-alert-icon ' + config.class;
      iconElement.innerHTML = '<i class="bx ' + config.icon + '"></i>';

      // Jalankan animasi ikon
      iconElement.classList.remove('show-animation');
      void iconElement.offsetWidth;
      iconElement.classList.add('show-animation');

      // Atur judul dan pesan
      titleElement.textContent = title || config.title;
      messageElement.textContent = message || '';

      // Atur warna tombol
      buttonElement.className = 'btn px-4 ' + config.button;
      buttonElement.textContent = 'Mengerti';

      // Tampilkan modal
      bootstrap.Modal.getOrCreateInstance(modalElement).show();
    };
  </script>

  <!-- Tambahan Halam Anak -->
  @stack('scripts')

</body>

</html>