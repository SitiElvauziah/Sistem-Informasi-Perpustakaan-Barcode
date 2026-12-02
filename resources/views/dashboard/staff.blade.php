<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Staff</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Panel Staff / Admin</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <h3 class="fw-bold text-danger">Selamat Datang, Staff {{ Auth::user()->name }}!</h3>
                <p class="text-muted">Anda berada di area kerja khusus Staff. Email
                    Anda: {{ Auth::user()->email }}</p>
                <span class="badge bg-danger fs-6">Role Access: STAFF</span>
            </div>
        </div>
    </div>
</body>

</html>