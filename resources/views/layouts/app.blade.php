<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'InventoryPro') - Sistem Manajemen Inventaris</title>

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 (External Library - poin j) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    {{-- SweetAlert2 (External Library - poin j) --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #e0e7ff;
            --secondary: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --text: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --bg: #f8fafc;
            --sidebar-w: 260px;
            --card-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 12px rgba(0,0,0,.04);
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            overflow-x: hidden;
        }

        /* ===================== SIDEBAR ===================== */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--dark);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform .3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
            flex-shrink: 0;
        }

        .brand-name {
            font-weight: 800;
            font-size: 18px;
            color: white;
            letter-spacing: -.3px;
        }

        .brand-tagline {
            font-size: 11px;
            color: rgba(255,255,255,.4);
            font-weight: 400;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 16px 12px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.1) transparent;
        }

        .nav-section {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255,255,255,.3);
            padding: 16px 8px 8px;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .nav-item a:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-item a.active {
            background: var(--primary);
            color: white;
        }

        .nav-item a i { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255,255,255,.06);
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-name { font-size: 13px; font-weight: 600; color: white; }
        .user-role { font-size: 11px; color: rgba(255,255,255,.4); }

        /* ===================== MAIN ===================== */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
        }

        .topbar-actions { display: flex; align-items: center; gap: 12px; }

        .btn-icon {
            width: 38px; height: 38px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            cursor: pointer;
            color: var(--text-muted);
            transition: all .2s;
        }

        .btn-icon:hover { background: var(--primary-light); color: var(--primary); border-color: var(--primary); }

        .content-area { padding: 28px; flex: 1; }

        /* ===================== CARDS ===================== */
        .card {
            border: 1px solid var(--border) !important;
            border-radius: 14px !important;
            box-shadow: var(--card-shadow) !important;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 22px;
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,.08) !important;
        }

        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }

        .stat-label {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* ===================== TABLES ===================== */
        .table-wrapper {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .table-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-title { font-size: 15px; font-weight: 700; }

        .table { margin-bottom: 0; }
        .table th {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--text-muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 12px 16px;
        }

        .table td {
            padding: 13px 16px;
            font-size: 14px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f8fafc; }

        /* ===================== BADGES ===================== */
        .badge-soft-success { background: #d1fae5; color: #065f46; }
        .badge-soft-warning { background: #fef3c7; color: #92400e; }
        .badge-soft-danger  { background: #fee2e2; color: #991b1b; }
        .badge-soft-primary { background: var(--primary-light); color: var(--primary-dark); }
        .badge-soft-info    { background: #cffafe; color: #164e63; }

        /* ===================== BUTTONS ===================== */
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            font-weight: 600 !important;
        }

        .btn-primary:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        /* ===================== ALERTS ===================== */
        .alert { border: none; border-radius: 10px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger   { background: #fee2e2; color: #991b1b; }
        .alert-warning  { background: #fef3c7; color: #92400e; }

        /* ===================== FORMS ===================== */
        .form-label { font-weight: 600; font-size: 13px; color: var(--text); }
        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            padding: 9px 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }

        /* ===================== STOCK BADGE ===================== */
        .stock-normal  { color: var(--success); font-weight: 600; }
        .stock-low     { color: var(--warning); font-weight: 600; }
        .stock-out     { color: var(--danger);  font-weight: 600; }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-box-seam-fill"></i></div>
        <div>
            <div class="brand-name">InventoryPro</div>
            <div class="brand-tagline">Sistem Manajemen Inventaris</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>

        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i> Dashboard
            </a>
        </div>

        <div class="nav-section">Inventaris</div>

        <div class="nav-item">
            <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories*') ? 'active' : '' }}">
                <i class="bi bi-tag-fill"></i> Kategori
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam-fill"></i> Produk
            </a>
        </div>

        <div class="nav-section">Transaksi</div>

        <div class="nav-item">
            <a href="{{ route('transactions.stock-in') }}" class="{{ request()->routeIs('transactions.stock-in*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down-left"></i> Stok Masuk
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('transactions.stock-out') }}" class="{{ request()->routeIs('transactions.stock-out*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-up-right"></i> Stok Keluar
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('transactions.index') }}" class="{{ request()->routeIs('transactions.index') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Riwayat Transaksi
            </a>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="nav-section">Manajemen</div>

        <div class="nav-item">
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-fill"></i> Laporan
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Kelola User
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="user-avatar">
            <div style="flex:1; min-width:0;">
                <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role_label }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn-icon" title="Logout" style="background:transparent;border:none;color:rgba(255,255,255,.4);">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- MAIN WRAPPER --}}
<div class="main-wrapper">
    {{-- TOPBAR --}}
    <header class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn-icon d-md-none" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        </div>
        <div class="topbar-actions">
            <span class="text-muted" style="font-size:13px;">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
        </div>
    </header>

    {{-- CONTENT --}}
    <main class="content-area">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

{{-- Bootstrap 5 JS (External Library - poin j) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

{{-- SweetAlert2 (External Library - poin j) --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Chart.js (External Library - poin j) --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Toggle sidebar untuk mobile
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }

    // Konfirmasi hapus dengan SweetAlert2
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: 'Data yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                borderRadius: '14px',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@stack('scripts')
</body>
</html>
