<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">

            <a class="navbar-brand fw-bold" href="#">Portal Pengguna</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <h3 class="fw-bold text-primary">Selamat Datang, {{ Auth::user()->name}}!</h3>
                <p class="text-muted">Anda berhasil masuk sebagai Admin.
                    Email Anda: {{ Auth::user()->email }}</p>
                <span class="badge bg-primary fs-6">Role Access: ADMIN</span>
            </div>
        </div>
    </div>
</body>

</html>