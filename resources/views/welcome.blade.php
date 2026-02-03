<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Perpustakaan</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
            display: flex;
            align-items: center;
        }

        .menu-card {
            transition: .3s;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }
    </style>
</head>
<body class="bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand h4 mb-0">📚 Sistem Perpustakaan</span>
        </div>
    </nav>

    {{-- CONTENT --}}
    <div class="content">
        <div class="container">

            <div class="text-center mb-4">
                <h3 class="fw-bold">Dashboard Perpustakaan</h3>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Data Siswa</h5>
                        <a href="/siswa" class="btn btn-primary btn-sm mt-2">Buka</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Data Petugas</h5>
                        <a href="/petugas" class="btn btn-success btn-sm mt-2">Buka</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Data Penulis</h5>
                        <a href="/penulis" class="btn btn-warning btn-sm mt-2">Buka</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Data Penerbit</h5>
                        <a href="/penerbit" class="btn btn-info btn-sm mt-2">Buka</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Data Buku</h5>
                        <a href="/buku" class="btn btn-secondary btn-sm mt-2">Buka</a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card menu-card text-center p-4">
                        <h5>Peminjaman</h5>
                        <a href="/peminjaman" class="btn btn-danger btn-sm mt-2">Buka</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-white border-top py-3">
        <div class="container text-center text-muted">
            © {{ date('Y') }} Sistem Perpustakaan | Laravel + Bootstrap
        </div>
    </footer>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
