<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Informasi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #F4F7FC;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }

        .register-wrapper {
            width: 100%;
            max-width: 990px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(22, 58, 107, 0.12);
        }

        .register-wrapper .row {
            align-items: stretch;
        }

        /* Panel kiri */
        .brand-panel {
            height: 100%;
            min-height: 100%;
            background: linear-gradient(145deg, #163A6B, #0D2850);
            color: white;
            padding: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .brand-icon {
            width: 75px;
            height: 75px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin-bottom: 20px;
        }

        .brand-panel h2 {
            font-size: 23px;
            font-weight: 700;
            line-height: 1.5;
        }

        .brand-panel p {
            font-size: 12px;
            color: #D8E5F7;
            line-height: 1.8;
        }

        .barcode-decoration {
            margin-top: 25px;
            font-size: 40px;
            opacity: 0.4;
        }

        /* Panel kanan */
        .form-panel {
            padding: 22px 40px;
        }

        .form-title {
            color: #163A6B;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .form-subtitle {
            color: #7A8798;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #344054;
            margin-bottom: 5px;
        }

        .form-control,
        .form-select {
            min-height: 40px;
            border: 1px solid #DCE3ED;
            border-radius: 9px;
            font-size: 13px;
            padding: 7px 10px;
        }

        .input-group-text {
            background: #F4F7FC;
            border: 1px solid #DCE3ED;
            color: #718096;
            font-size: 14px;
        }


        .password-input {
            border-radius: 0 !important;
        }

        .password-toggle {
            cursor: pointer;
            border-left: 0;
            border-radius: 0 9px 9px 0;
        }

        .password-toggle:hover {
            color: #2F80ED;
        }

        .btn-register {
            background: linear-gradient(135deg, #2F80ED, #163A6B);
            color: white;
            border: none;
            border-radius: 9px;
            min-height: 42px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-register:hover {
            color: white;
            opacity: 0.9;
        }

        .login-link {
            color: #2F80ED;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        /* Tampilan HP */
        @media (max-width: 767px) {
            body {
                align-items: flex-start;
            }

            .brand-panel {
                min-height: 190px;
                padding: 20px;
            }

            .brand-icon {
                width: 60px;
                height: 60px;
                font-size: 30px;
                margin-bottom: 10px;
            }

            .brand-panel h2 {
                font-size: 20px;
            }

            .barcode-decoration {
                display: none;
            }

            .form-panel {
                padding: 22px;
            }

            .form-panel small {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="register-wrapper">
        <div class="row g-0">

            <!-- PANEL KIRI -->
            <div class="col-md-5 d-flex">
                <div class="brand-panel w-100">

                    <div class="brand-icon">
                        <i class="bi bi-book-half"></i>
                    </div>

                    <h2>Sistem Informasi Perpustakaan</h2>

                    <p class="mb-2">SMP Negeri 2 Margaasih</p>

                    <p>
                        Sistem pengelolaan data anggota, buku,
                        peminjaman, dan pengembalian berbasis barcode.
                    </p>

                    <div class="barcode-decoration">
                        <i class="bi bi-upc-scan"></i>
                    </div>

                </div>
            </div>

            <!-- PANEL KANAN -->
            <div class="col-md-7">
                <div class="form-panel">

                    <h3 class="form-title">Registrasi Akun</h3>

                    <p class="form-subtitle">
                        Silakan lengkapi formulir untuk membuat akun baru.
                    </p>

                    @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}" required>
                            </div>
                            @error('name')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Masukkan alamat email"
                                    value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div class="mb-3">
                            <label class="form-label">Daftar Sebagai</label>
                            <select name="role"
                                class="form-select @error('role') is-invalid @enderror" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                    Admin (Pengelola Sistem)
                                </option>
                                <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>
                                    Staff (Melayani Operasional)
                                </option>
                            </select>
                            @error('role')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input type="password" name="password" id="password"
                                    class="form-control password-input @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password" required>

                                <span class="input-group-text password-toggle"
                                    onclick="togglePassword('password', 'mataPassword')">
                                    <i class="bi bi-eye" id="mataPassword"></i>
                                </span>
                            </div>
                            @error('password')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-4">
                            <label class="form-label">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-shield-lock"></i>
                                </span>

                                <input type="password" name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control password-input"
                                    placeholder="Ulangi password" required>

                                <span class="input-group-text password-toggle"
                                    onclick="togglePassword('password_confirmation', 'mataKonfirmasi')">
                                    <i class="bi bi-eye" id="mataKonfirmasi"></i>
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register w-100">
                            <i class="bi bi-person-plus me-2"></i>
                            Daftar Akun
                        </button>

                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="login-link">
                                Login di sini
                            </a>
                        </small>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>