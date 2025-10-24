<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-4">Daftar Mata Kuliah</h3>

    <a href="{{ route('matakuliah.create-form') }}" class="btn btn-primary mb-3">+ Tambah Mata Kuliah</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>Jurusan</th>
                <th>Dosen</th>
                <th>SKS</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matakuliahs as $mk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mk->kode_MK }}</td>
                <td>{{ $mk->nama_matakuliah }}</td>
                <td>{{ $mk->jurusan }}</td>
                <td>{{ $mk->id_dosen }}</td>
                <td>{{ $mk->sks }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('matakuliah.update', $mk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('matakuliah.delete', $mk->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus mata kuliah ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data mata kuliah.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
