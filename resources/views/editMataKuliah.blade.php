<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <title>Edit Mata Kuliah</title>
</head>
<body class="bg-dark">
    <div class="container mt-5">
        <h2 class="text-center text-light mb-4">Edit Mata Kuliah</h2>
        <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="mb-3 text-light">
                <label for="kode" class="form-label">Kode Mata Kuliah</label>
                <input type="text" class="form-control" id="kode" name="kode" value="{{ $matakuliah->kode }}">
            </div>
            <div class="mb-3 text-light">
                <label for="nama_matakuliah" class="form-label">Nama Mata Kuliah</label>
                <input type="text" class="form-control" id="nama_matakuliah" name="nama_matakuliah" value="{{ $matakuliah->nama_matakuliah }}">
            </div>
            <div class="d-grid gap-7 d-md-block">
                <button type="submit" class="btn btn-light">Perbarui</button>
                <button type="reset" class="btn btn-light">Batal</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>