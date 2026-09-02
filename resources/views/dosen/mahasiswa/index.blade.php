<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interface Dosen - Bimbingan & Konsultasi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Utama dengan Tombol Login Admin -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dosen.mahasiswa.index') }}">
            🎓 SIM Bimbingan Dosen
        </a>
        <div class="d-flex align-items-center gap-2">
            <!-- Tombol Tautan Langsung ke Login Admin -->
            <a href="{{ route('admin.login') }}" class="btn btn-dark btn-sm fw-bold">
                🔐 Login Admin
            </a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold">Daftar Mahasiswa Bimbingan & Konsultasi</h5>
            <a href="{{ route('dosen.mahasiswa.create') }}" class="btn btn-light btn-sm fw-bold">+ Tambah Mahasiswa</a>
        </div>
        <div class="card-body">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>Jadwal Konsultasi</th> 
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswa as $index => $mhs)
                            <!-- Mengambil data konsultasi terbaru -->
                            @php
                                $latestKonsultasi = $mhs->konsultasi->first();
                            @endphp
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $mhs->nim }}</td>
                                <td>{{ $mhs->nama }}</td>
                                <td>{{ $mhs->jurusan }}</td>
                                <td class="text-center">{{ $mhs->angkatan }}</td>
                                
                                <!-- Kolom Tampilan Tanggal & Jam -->
                                <td class="text-center">
                                    @if($latestKonsultasi && $latestKonsultasi->jadwal_temu)
                                        <span class="badge bg-primary text-white p-2">
                                            📅 {{ \Carbon\Carbon::parse($latestKonsultasi->jadwal_temu)->translatedFormat('d M Y, H:i') }} WIB
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">Belum dijadwalkan</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <!-- Tombol Buka Ruang Konsultasi -->
                                    <a href="{{ route('dosen.konsultasi.show', $mhs->id) }}" class="btn btn-info btn-sm text-white fw-bold">
                                        💬 Konsultasi
                                    </a>

                                    <!-- Tombol Edit Data Mahasiswa -->
                                    <a href="{{ route('dosen.mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    <!-- Tombol Hapus Mahasiswa -->
                                    <form action="{{ route('dosen.mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Belum ada data mahasiswa bimbingan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $mahasiswa->links() }}
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>