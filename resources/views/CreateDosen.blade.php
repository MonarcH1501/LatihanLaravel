<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($dosen) ? 'Edit Dosen' : 'Tambah Dosen' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ isset($dosen) ? 'Edit Dosen' : 'Form Tambah Dosen' }}</h4>
        </div>
        <div class="card-body">
            <form 
                action="{{ isset($dosen) ? route('dosen.update', $dosen->id) : route('dosen.store') }}" 
                method="POST"
            >
                @csrf
                @if(isset($dosen))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label class="form-label">NIDN</label>
                    <input type="text" name="nidn" class="form-control" placeholder="Masukkan NIDN"
                        value="{{ old('nidn', $dosen->nidn ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap"
                        value="{{ old('name', $dosen->name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir"
                        value="{{ old('tempat_lahir', $dosen->tempat_lahir ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                        value="{{ old('tanggal_lahir', $dosen->tanggal_lahir ?? '') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jurusan</label>
                    <select name="jurusan" class="form-select" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Bisnis Digital" 
                            {{ old('jurusan', $dosen->jurusan ?? '') == 'Bisnis Digital' ? 'selected' : '' }}>
                            Bisnis Digital
                        </option>
                        <option value="Sistem dan Teknologi Informasi" 
                            {{ old('jurusan', $dosen->jurusan ?? '') == 'Sistem dan Teknologi Informasi' ? 'selected' : '' }}>
                            Sistem dan Teknologi Informasi
                        </option>
                        <option value="Kewirausahaan" 
                            {{ old('jurusan', $dosen->jurusan ?? '') == 'Kewirausahaan' ? 'selected' : '' }}>
                            Kewirausahaan
                        </option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {{ isset($dosen) ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
