<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">Tambah Mata Kuliah</h3>

   <form method="POST" action="{{ route('matakuliah.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kode Mata Kuliah</label>
        <input type="text" name="kode_MK" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Nama Mata Kuliah</label>
        <input type="text" name="nama_matakuliah" class="form-control" required>
    </div>

    <div class="mb-3">
        <select name="jurusan" class="form-select" required>
        <option value="Bisnis Digital">Bisnis Digital</option>
        <option value="Sistem Teknologi Informasi">Sistem Teknologi Informasi</option>
        <option value="Kewirausahaan">Kewirausahaan</option>
</select>
    </div>

    <div class="mb-3">
        <label class="form-label">ID Dosen</label>
        <input type="text" name="id_dosen" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">SKS</label>
        <input type="number" name="sks" class="form-control" min="1" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>
