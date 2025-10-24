<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Relasi Mahasiswa & Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">Daftar Relasi Mahasiswa & Mata Kuliah</h3>

    <a href="{{ route('pivot.create') }}" class="btn btn-primary mb-3">+ Tambah Relasi</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama Mahasiswa</th>
                <th>Mata Kuliah Diambil</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td><strong>{{ $mhs->nama }}</strong></td>
                    <td>
                        @if($mhs->matakuliah->isEmpty())
                            <em>Belum mengambil mata kuliah</em>
                        @else
                            <ul class="mb-0">
                                @foreach ($mhs->matakuliah as $mk)
                                    <li>{{ $mk->nama_matakuliah }} ({{ $mk->sks }} SKS)</li>
                                @endforeach
                            </ul>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
