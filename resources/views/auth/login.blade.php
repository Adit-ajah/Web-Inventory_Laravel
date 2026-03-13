<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InventoryPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --dark: #0f172a;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f172a;
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #312e81 0%, #1e1b4b 40%, #0f172a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79,70,229,.3) 0%, transparent 70%);
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -100px; left: -100px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6,182,212,.2) 0%, transparent 70%);
        }

        .brand-logo {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: white;
            margin-bottom: 24px;
            box-shadow: 0 12px 40px rgba(79,70,229,.4);
            position: relative; z-index: 1;
        }

        .brand-title {
            font-size: 36px;
            font-weight: 800;
            color: white;
            letter-spacing: -1px;
            position: relative; z-index: 1;
        }

        .brand-subtitle {
            font-size: 16px;
            color: rgba(255,255,255,.5);
            margin-top: 8px;
            position: relative; z-index: 1;
            text-align: center;
        }

        .features {
            margin-top: 48px;
            position: relative; z-index: 1;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .feature-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.1);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #a5b4fc;
            font-size: 14px;
        }

        .feature-text {
            font-size: 14px;
            color: rgba(255,255,255,.7);
        }

        .right-panel {
            width: 420px;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 48px;
        }

        .login-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .login-sub {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 36px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        .form-control {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all .2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            font-weight: 700;
            color: white;
            width: 100%;
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 4px 14px rgba(79,70,229,.35);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79,70,229,.45);
        }

        .demo-creds {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 12px;
            color: #64748b;
            margin-top: 24px;
            width: 100%;
        }

        .demo-creds strong { color: #4f46e5; }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 28px; }
        }
    </style>
</head>
<body>

{{-- LEFT PANEL --}}
<div class="left-panel">
    <div class="brand-logo"><i class="bi bi-box-seam-fill"></i></div>
    <div class="brand-title">InventoryPro</div>
    <div class="brand-subtitle">Sistem Manajemen Inventaris Modern</div>

    <div class="features">
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-graph-up"></i></div>
            <div class="feature-text">Pantau stok secara real-time</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-arrow-left-right"></i></div>
            <div class="feature-text">Catat transaksi masuk & keluar</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-bar-chart"></i></div>
            <div class="feature-text">Laporan komprehensif & ekspor data</div>
        </div>
        <div class="feature-item">
            <div class="feature-icon"><i class="bi bi-bell"></i></div>
            <div class="feature-text">Peringatan stok otomatis</div>
        </div>
    </div>
</div>

{{-- RIGHT PANEL --}}
<div class="right-panel">
    <div style="width:100%;max-width:320px;">
        <div class="login-title">Selamat Datang 👋</div>
        <div class="login-sub">Masuk ke akun InventoryPro Anda</div>

        @if(session('error'))
        <div class="alert" style="background:#fee2e2;color:#991b1b;border-radius:10px;font-size:13px;padding:12px 16px;margin-bottom:20px;">
            <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
        </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="admin@inventory.com"
                       autocomplete="email" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="passwordInput"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    <button type="button" class="btn" style="border:1.5px solid #e2e8f0;border-left:none;border-radius:0 10px 10px 0;"
                            onclick="togglePassword()">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
            </button>
        </form>

        <div class="demo-creds">
            <div class="mb-1"><strong>Admin:</strong> admin@inventory.com / password123</div>
            <div><strong>Staff:</strong> staff@inventory.com / password123</div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /**
     * Toggle tampilkan/sembunyikan password
     * Menerapkan: Fungsi DOM (poin e), if-else (poin d)
     */
    function togglePassword() {
        const input   = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');

        // If-else untuk toggle (poin d - percabangan)
        if (input.type === 'password') {
            input.type = 'text';
            eyeIcon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            eyeIcon.className = 'bi bi-eye';
        }
    }
</script>
</body>
</html>
