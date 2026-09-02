<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Bimbingan Akademik - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: calc(100vh - 60px);
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
        }
        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #e9ecef;
            color: #0d6efd;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4" style="height: 60px;">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-5" href="{{ route('dashboard') }}">Sistem Bimbingan Akademik</a>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <button class="btn btn-light position-relative p-2 rounded-circle border-0">🔔</button>
            <div class="d-flex align-items-center gap-2 fw-semibold">
                👤 <span>{{ Auth::user()->name ?? 'Dosen' }}</span>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar p-3">
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link active">🏠 Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('permintaan.index') }}" class="nav-link">📋 Permintaan</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('jadwal.index') }}" class="nav-link">📅 Jadwal</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dosen.mahasiswa') }}" class="nav-link">👨‍🎓 Mahasiswa</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('riwayat.index') }}" class="nav-link">📝 Riwayat</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profil.index') }}" class="nav-link">⚙️ Profil</a>
                </li>
                <li class="nav-item mt-4">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-danger w-100 text-start border-0 bg-transparent fw-bold">
                            🚪 Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- KONTEN UTAMA -->
        <main class="col-md-9 col-lg-10 p-4">
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">Selamat datang, {{ Auth::user()->name ?? 'Dosen' }}! 👋</h3>
                <p class="text-muted">Kelola konsultasi mahasiswa dengan mudah.</p>
            </div>

            <!-- KARTU STATISTIK -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 bg-white text-center p-3">
                        <h2 class="fw-bold text-primary mb-0">{{ $menunggu ?? $totalMenunggu ?? 0 }}</h2>
                        <small class="text-muted fw-semibold">Menunggu Response</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 bg-white text-center p-3">
                        <h2 class="fw-bold text-warning mb-0">{{ $hariIni ?? $totalHariIni ?? 0 }}</h2>
                        <small class="text-muted fw-semibold">Jadwal Hari Ini</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 bg-white text-center p-3">
                        <h2 class="fw-bold text-success mb-0">{{ $selesai ?? $totalSelesai ?? 0 }}</h2>
                        <small class="text-muted fw-semibold">Selesai / Disetujui</small>
                    </div>
                </div>
            </div>

            <!-- PENGINGAT JADWAL KONSULTASI MENDATANG (DINAMIS DARI DATABASE) -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">⏰ Pengingat Jadwal Konsultasi Mendatang</h5>
                    <a href="{{ route('jadwal.index') }}" class="small text-decoration-none fw-semibold">Lihat Semua Jadwal →</a>
                </div>

                @forelse($jadwalMendatang ?? $jadwalPengingat as $jadwal)
                    <div class="d-flex justify-content-between align-items-center p-3 mb-2 bg-light rounded-3 border-start border-4 border-primary">
                        <div>
                            <!-- FALLBACK NAMA MAHASISWA DARI MOBILE DAN RELASI LOKAL -->
                            <h6 class="fw-bold mb-1 text-dark">
                                👤 {{ $jadwal->nama_mahasiswa ?? $jadwal->mahasiswa->nama ?? 'Mahasiswa' }}
                            </h6>
                            <small class="text-muted">
                                📍 {{ $jadwal->metode ?? 'Tatap Muka' }} ({{ $jadwal->lokasi ?? 'Ruang Dosen' }}) | NIM: {{ $jadwal->nim ?? '-' }}
                            </small>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-1 d-inline-block">
                                {{ $jadwal->topik }}
                            </span>
                            <div class="fw-semibold text-dark small">
                                🕒 {{ !empty($jadwal->jam_mulai) ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') : ($jadwal->jam ?? '-') }} WIB
                            </div>
                            <div class="text-muted small">
                                📅 {{ !empty($jadwal->tanggal) ? \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') : '-' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-light text-center border-0 text-muted my-2 py-3">
                        Belum ada jadwal konsultasi mendatang.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.bundle.min.js"></script>
</body>
</html>