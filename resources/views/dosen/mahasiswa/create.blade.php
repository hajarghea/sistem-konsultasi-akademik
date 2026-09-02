<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa Bimbingan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tambah Mahasiswa Bimbingan</h5>
                    <a href="{{ route('dosen.mahasiswa.index') }}" class="btn btn-light btn-sm">Kembali</a>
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

                    <form action="{{ route('dosen.mahasiswa.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nim" class="form-label fw-bold">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 202401001">
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Ahmad Dahlan">
                        </div>

                        <div class="mb-3">
                            <label for="jurusan" class="form-label fw-bold">Jurusan / Program Studi</label>
                            <input type="text" class="form-control" id="jurusan" name="jurusan" value="{{ old('jurusan') }}" required placeholder="Contoh: Teknik Informatika">
                        </div>

                        <div class="mb-3">
                            <label for="angkatan" class="form-label fw-bold">Angkatan</label>
                            <input type="number" class="form-control" id="angkatan" name="angkatan" value="{{ old('angkatan') }}" required placeholder="Contoh: 2024">
                        </div>

                        <!-- Input Tanggal & Jam Konsultasi Terpisah -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jadwal Konsultasi (Opsional)</label>
                            <div class="row g-2">
                                <div class="col-md-7">
                                    <input type="date" class="form-control" name="tanggal_temu" value="{{ old('tanggal_temu') }}">
                                </div>
                                <div class="col-md-5">
                                    <input type="time" class="form-control" name="jam_temu" value="{{ old('jam_temu', '09:00') }}">
                                </div>
                            </div>
                            <div class="form-text">Pilih tanggal bimbingan perdana. Jam default adalah 09:00 jika tidak diubah.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">Simpan Data</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>