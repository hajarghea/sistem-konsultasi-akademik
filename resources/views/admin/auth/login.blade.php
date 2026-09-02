<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Bimbingan Akademik</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card login-card border-0 shadow-lg p-4">
    <div class="card-body">
        <div class="text-center mb-4">
            <div class="fs-1 mb-2">🎓</div>
            <h4 class="fw-bold text-dark mb-1">Sistem Bimbingan</h4>
            <p class="text-muted small">Silakan login sebagai <strong>Admin</strong></p>
        </div>

        <!-- Form mengarah langsung ke Dashboard -->
        <form action="{{ route('dashboard') }}" method="GET">
            @csrf
            
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold text-dark small">Email / NIP</label>
                <input type="text" class="form-control form-control-lg fs-6" id="email" name="email" placeholder="Masukkan email atau NIP" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold text-dark small">Password</label>
                <input type="password" class="form-control form-control-lg fs-6" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                </div>
                <a href="#" class="small text-decoration-none text-primary">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-3 mb-3">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center">
            <small class="text-muted">&copy; 2026 Sistem Bimbingan Akademik</small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>