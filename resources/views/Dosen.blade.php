<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-4">Daftar Dosen</h3>

    <a href="{{ route('dosen.create-form') }}" class="btn btn-primary mb-3">Tambah Dosen</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>NIDN</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dosens as $dosen)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $dosen->nidn }}</td>
                    <td>{{ $dosen->name }}</td>
                    <td>{{ $dosen->tempat_lahir }}</td>
                    <td>{{ $dosen->tanggal_lahir }}</td>
                    <td>{{ $dosen->jurusan }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('dosen.update-form', $dosen->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form method="POST" action="{{ route('dosen.delete', $dosen->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus dosen ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
