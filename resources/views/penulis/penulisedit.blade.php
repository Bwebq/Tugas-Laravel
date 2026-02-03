<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penerbit</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">📚 Sistem Perpustakaan</span>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Edit Penulis</h5>
            </div>

            <div class="card-body">
                <form action="/penulis/{{ $penulis->id_penulis }}/update" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">ID</label>
                        <input type="text" name="id_penulis" class="form-control" readonly value="{{ $penulis->id_penulis }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Penulis</label>
                        <input type="text" name="nama_penulis" class="form-control" value="{{ $penulis->nama_penulis }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="hp_penulis" class="form-control" value="{{ $penulis->hp_penulis }}" >
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="/siswa" class="btn btn-secondary">
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>