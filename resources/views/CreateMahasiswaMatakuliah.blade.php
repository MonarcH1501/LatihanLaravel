<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Relasi Mahasiswa & Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Relasi Mahasiswa & Mata Kuliah</h4>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pivot.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Mahasiswa</label>
                    <select name="id_mahasiswa" class="form-select" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach ($mahasiswas as $mhs)
                            <option value="{{ $mhs->id }}">{{ $mhs->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="id_matakuliah[]" class="form-select" multiple required>
                        @foreach ($matakuliahs as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->nama_matakuliah }} ({{ $mk->kode_MK }})</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tekan Ctrl (Windows) atau Cmd (Mac) untuk memilih lebih dari satu.</small>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('pivot.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
