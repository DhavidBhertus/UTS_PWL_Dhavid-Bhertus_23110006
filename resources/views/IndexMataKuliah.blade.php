<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        table {
            border-collapse: collapse; 
            width: 100%;
        }
        th, td {
            border: 1px solid black; 
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2; 
        }
    </style>
</head>
<body>
    <div>
        <h1 class="text-center">Daftar Mata Kuliah</h1>
        <button class="btn mb-3">
            <a href="{{ route('matakuliah.create') }}" class="btn btn-success">Tambah Mata Kuliah</a>
        </button>
        <button class="btn mb-3">
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-warning">Absensi Mahasiswa</a>
        </button>
        <br>
        <table class="table table-striped table-striped-columns table-bordered">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Kode Mata Kuliah</th>
                    <th scope="col">Nama Mata Kuliah</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($matakuliahs as $matakuliah)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $matakuliah->kode }}</td>
                    <td>{{ $matakuliah->nama_matakuliah }}</td>
                    <td>
                        <button type="button" class="btn btn-primary"><a class="text-light" href="{{ route('matakuliah.edit', $matakuliah->id) }}">Edit</a></button>
                        <form action="{{ route('matakuliah.destroy', $matakuliah->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
    </div>
</body>
</html>