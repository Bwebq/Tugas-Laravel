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
                <h5 class="mb-0">Data Siswa</h5>
            </div>

            <div class="card-body">

                <div class="d-flex justify-content-end mb-3">
                    <a href="/siswa/tambah" class="btn btn-primary">
                        + Tambah Siswa
                    </a>
                </div>

                <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswa as $ds)
                        <tr>
                            <td>{{ $ds->id_siswa }}</td>
                            <td>{{ $ds->nis }}</td>
                            <td>{{ $ds->nama_siswa }}</td>
                            <td>{{ $ds->kelas }}</td>
                            <td>{{ $ds->alamat }}</td>
                            <td>{{ $ds->hp_siswa }}</td>
                            <td>
                                <a href="{{ route('siswa/siswaedit', $ds->id_siswa) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('siswa.destroy', $ds->id_siswa) }}" 
                                    method="POST" 
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin mau hapus siswa ini?')">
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
