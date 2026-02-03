<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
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
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Data Penulist</h5>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-end mb-3">
                    <a href="/penulis/tambah" class="btn btn-primary">
                        + Tambah Penulis
                    </a>
                </div>

                <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penulis as $pb)
                        <tr>
                            <td>{{ $pb->id_penulis }}</td>
                            <td>{{ $pb->nama_penulis }}</td>
                            <td>{{ $pb->hp_penulis }}</td>
                            <td>
                                <a href="{{ route('penulis/edit', $pb->id_penulis) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('penulis.destroy', $pb->id_penulis) }}" 
                                    method="POST" 
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin mau hapus penulis ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
