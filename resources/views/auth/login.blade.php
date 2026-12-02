<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Sistem Informasi Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #163A6B;
            --secondary: #2F80ED;
            --light-blue: #EAF2FF;
            --text: #374151;
            --muted: #7185A6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            background:
                radial-gradient(circle at 10% 10%, #D9E8FF 0, transparent 30%),
                radial-gradient(circle at 90% 90%, #D9E8FF 0, transparent 30%),
                #F4F7FC;
            color: var(--text);
        }

        /* KARTU UTAMA */
        .login-wrapper {
            width: 100%;
            max-width: 990px;
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(22, 58, 107, 0.12);
        }

        /* PANEL KIRI */
        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #163A6B, #0D2850);
            color: white;
            padding: 32px 35px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 540px;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(47, 128, 237, 0.15);
            right: -150px;
            top: 120px;
        }

        .brand-content,
        .brand-illustration,
        .brand-quote {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .brand-title {
            font-size: 25px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 7px;
        }

        .brand-school {
            color: #C7DAF8;
            font-size: 12px;
            margin-bottom: 0;
        }

        .brand-line {
            width: 55px;
            height: 4px;
            border-radius: 5px;
            background: var(--secondary);
            margin: 18px 0;
        }

        .brand-description {
            font-size: 12px;
            line-height: 1.8;
            color: #D6E4FA;
            max-width: 320px;
            margin-bottom: 0;
        }

        .brand-illustration {
            text-align: center;
            padding: 12px 0;
        }

        .brand-illustration i {
            font-size: 90px;
            color: #8DBBFF;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, .15));
        }

        .barcode-decoration {
            display: flex;
            justify-content: center;
            gap: 4px;
            margin-top: 10px;
        }

        .barcode-decoration span {
            display: block;
            width: 3px;
            height: 23px;
            background: #D8E8FF;
            border-radius: 2px;
        }

        .barcode-decoration span:nth-child(3n) {
            width: 6px;
        }

        .brand-quote {
            font-size: 11px;
            color: #C7DAF8;
            line-height: 1.7;
        }

        /* PANEL KANAN */
        .form-panel {
            padding: 35px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 22px;
        }

        .form-heading h2 {
            color: var(--primary);
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        .form-label {
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        /* INPUT */
        .form-control {
            min-height: 46px;
            border: 1px solid #D6E2F4;
            border-radius: 10px !important;
            padding: 10px 15px;
            font-family: inherit;
            font-size: 12px;
            color: var(--text);
            background-color: #FCFDFF;
        }

        .form-control::placeholder {
            color: #9AABC4;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(47, 128, 237, 0.10);
            background: #fff;
        }

        /* PASSWORD DAN IKON MATA */
        .input-group-custom {
            position: relative;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 16px;
            z-index: 2;
        }

        .input-group-custom .form-control {
            padding-left: 40px;
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted);
            cursor: pointer;
            z-index: 3;
            padding: 5px;
            font-size: 15px;
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        /* INGAT SAYA */
        .form-check {
            margin-bottom: 18px;
        }

        .form-check-input {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }

        .form-check-label {
            font-size: 11px;
            color: var(--text);
            margin-left: 5px;
            cursor: pointer;
        }

        /* TOMBOL LOGIN */
        .btn-login {
            width: 100%;
            min-height: 46px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, var(--primary), #24549A);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn-login:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(47, 128, 237, 0.2);
        }

        /* LINK REGISTER */
        .register-text {
            text-align: center;
            font-size: 11px;
            margin-top: 18px;
            color: var(--muted);
        }

        .register-text a {
            color: var(--secondary);
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* ALERT */
        .alert {
            font-size: 11px;
            border-radius: 10px;
            padding: 10px 35px 10px 12px;
        }

        .alert .btn-close {
            padding: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .login-wrapper {
                max-width: 480px;
                grid-template-columns: 1fr;
                border-radius: 18px;
            }

            .brand-panel {
                min-height: auto;
                padding: 25px 28px;
            }

            .brand-logo {
                width: 52px;
                height: 52px;
                font-size: 30px;
                margin-bottom: 12px;
            }

            .brand-title {
                font-size: 21px;
            }

            .brand-line {
                margin: 14px 0;
            }

            .brand-description {
                margin-bottom: 0;
            }

            .brand-illustration {
                display: none;
            }

            .brand-quote {
                margin-top: 15px;
            }

            .form-panel {
                padding: 30px 25px;
            }

            .form-heading h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        <!-- PANEL IDENTITAS PERPUSTAKAAN -->
        <div class="brand-panel">

            <div class="brand-content">

                <div class="brand-logo">
                    <i class="bi bi-book-half"></i>
                </div>

                <h1 class="brand-title">
                    Sistem Informasi<br>
                    Perpustakaan
                </h1>

                <p class="brand-school">
                    SMP Negeri 2 Margaasih
                </p>

                <div class="brand-line"></div>

                <p class="brand-description">
                    Kelola data buku, anggota, dan transaksi
                    peminjaman dengan mudah menggunakan
                    teknologi barcode.
                </p>

            </div>

            <div class="brand-illustration">

                <i class="bi bi-upc-scan"></i>

                <div class="barcode-decoration">
                    <span></span><span></span><span></span>
                    <span></span><span></span><span></span>
                    <span></span><span></span><span></span>
                    <span></span><span></span><span></span>
                    <span></span><span></span><span></span>
                </div>

            </div>

            <div class="brand-quote">
                <i class="bi bi-quote fs-4"></i>
                <p class="mb-1">Buku adalah jendela dunia.</p>
                <span>Literasi untuk masa depan.</span>
            </div>

        </div>

        <!-- PANEL FORM LOGIN -->
        <div class="form-panel">

            <div class="form-heading">
                <h2>Login Sistem</h2>

                <p>
                    Selamat datang! Silakan masuk ke akun Anda
                    untuk melanjutkan ke sistem perpustakaan.
                </p>
            </div>

            <!-- PESAN BERHASIL -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <div class="input-group-custom">

                        <i class="bi bi-lock input-icon"></i>

                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required>

                        <button type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', 'mataPassword')">

                            <i class="bi bi-eye" id="mataPassword"></i>

                        </button>

                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- INGAT SAYA -->
                <div class="form-check">
                    <input class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember">

                    <label class="form-check-label" for="remember">
                        Ingat Saya (Remember Me)
                    </label>
                </div>

                <!-- TOMBOL LOGIN -->
                <button type="submit" class="btn-login">
                    Masuk / Login
                </button>

            </form>
            
        </div>

    </div>

    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- TOGGLE PASSWORD -->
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
