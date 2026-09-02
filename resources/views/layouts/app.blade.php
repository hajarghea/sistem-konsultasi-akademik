<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Bimbingan Akademik')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Style Sidebar Kiri */
        .sidebar {
            width: 250px;
            min-width: 250px;
            min-height: calc(100vh - 57px);
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            padding: 20px 16px !important;
        }
        .sidebar .nav {
            margin: 0;
            padding: 0;
        }
        .sidebar .nav-link {
            color: #333;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #e9ecef;
            color: #0d6efd;
            font-weight: 600;
        }
        /* Top Navbar */
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            height: 57px;
        }
    </style>
</head>
<body>

    <!-- TOP NAVBAR -->
    <nav class="navbar navbar-expand-lg top-navbar px-4 sticky-top">
        <div class="container-fluid p-0">
            <a class="navbar-brand fw-bold text-dark fs-5" href="{{ route('dashboard') }}">Sistem Bimbingan Akademik</a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="fs-5" style="cursor: pointer;">🔔</span>
                <a href="{{ route('profil.index') }}" class="d-flex align-items-center gap-2 fw-semibold text-dark text-decoration-none">
                    <span>👤</span> Dosen
                </a>
            </div>
        </div>
    </nav>

    <!-- WRAPPER SIDEBAR & KONTEN -->
    <div class="d-flex align-items-stretch">
        <!-- SIDEBAR NAVIGASI KIRI -->
        <aside class="sidebar d-none d-md-block">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="fs-5">🏠</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('permintaan.index') }}" class="nav-link {{ request()->routeIs('permintaan.*') ? 'active' : '' }}">
                        <span class="fs-5">📋</span>
                        <span>Permintaan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('jadwal.index') }}" class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                        <span class="fs-5">📅</span>
                        <span>Jadwal</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('dosen.mahasiswa') }}" class="nav-link {{ request()->routeIs('dosen.mahasiswa') ? 'active' : '' }}">
                        <span class="fs-5">👨‍🎓</span>
                        <span>Mahasiswa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('riwayat.index') }}" class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}">
                        <span class="fs-5">📝</span>
                        <span>Riwayat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                        <span class="fs-5">⚙️</span>
                        <span>Profil</span>
                    </a>
                </li>
                <li class="nav-item mt-3 border-top pt-3">
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link text-danger border-0 bg-transparent text-start">
                            <span class="fs-5">🚪</span>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="flex-grow-1 p-4 overflow-auto">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>