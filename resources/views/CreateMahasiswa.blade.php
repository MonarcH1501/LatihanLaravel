<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($mahasiswa) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ isset($mahasiswa) ? 'Edit Mahasiswa' : 'Form Tambah Mahasiswa' }}</h4>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form 
                action="{{ isset($mahasiswa) ? route('mahasiswa.update', $mahasiswa->id) : route('mahasiswa.store') }}" 
                method="POST"
            >
                @csrf
                @if(isset($mahasiswa))
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control" 
                        placeholder="Masukkan nama lengkap" 
                        value="{{ old('name', $mahasiswa->name ?? '') }}" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input 
                        type="text" 
                        id="nim" 
                        name="nim" 
                        class="form-control" 
                        placeholder="Masukkan NIM" 
                        value="{{ old('nim', $mahasiswa->nim ?? '') }}" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input 
                        type="text" 
                        id="tempat_lahir" 
                        name="tempat_lahir" 
                        class="form-control" 
                        placeholder="Masukkan tempat lahir"
                        value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir ?? '') }}" 
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input 
                        type="date" 
                        id="tanggal_lahir" 
                        name="tanggal_lahir" 
                        class="form-control"
                        value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir ?? '') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    @php
                        $jurusan = old('jurusan', $mahasiswa->jurusan ?? '');
                    @endphp
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jurusan" value="Bisnis Digital" id="bisnis_digital"
                            {{ $jurusan == 'Bisnis Digital' ? 'checked' : '' }}>
                        <label class="form-check-label" for="bisnis_digital">Bisnis Digital</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jurusan" value="Kewirausahaan" id="kewirausahaan"
                            {{ $jurusan == 'Kewirausahaan' ? 'checked' : '' }}>
                        <label class="form-check-label" for="kewirausahaan">Kewirausahaan</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jurusan" value="Sistem dan Teknologi Informasi" id="sti"
                            {{ $jurusan == 'Sistem dan Teknologi Informasi' ? 'checked' : '' }}>
                        <label class="form-check-label" for="sti">Sistem dan Teknologi Informasi</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="angkatan" class="form-label">Angkatan</label>
                    <input 
                        type="number" 
                        id="angkatan" 
                        name="angkatan" 
                        class="form-control" 
                        placeholder="Masukkan tahun angkatan"
                        value="{{ old('angkatan', $mahasiswa->angkatan ?? '') }}" 
                        required
                        min="2000"
                        max="2030"
                    >
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        {{ isset($mahasiswa) ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>