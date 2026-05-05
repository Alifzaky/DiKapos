{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dikapos') — Sistem POS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 240px;
            --primary: #e85d04;
            --primary-dark: #c44f03;
        }
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #1a1c23;
            position: fixed;
            top: 0; left: 0;
            transition: transform .3s;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-brand h5 { color: var(--primary); font-weight: 800; letter-spacing: 1px; margin: 0; }
        .sidebar-brand small { color: rgba(255,255,255,.4); font-size: 11px; }
        .nav-link {
            color: rgba(255,255,255,.6);
            padding: .6rem 1.5rem;
            border-radius: 8px;
            margin: 2px 8px;
            transition: all .2s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(232,93,4,.15);
            color: var(--primary);
        }
        .nav-link i { width: 20px; }
        .main-content { margin-left: var(--sidebar-width); padding: 1.5rem; }
        .navbar-top {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: .75rem 1.5rem;
            margin: -1.5rem -1.5rem 1.5rem;
        }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.05); }
        .stat-card { border-left: 4px solid var(--primary); }
        .badge-admin { background: #e85d04; }
        .badge-kasir { background: #3b82f6; }
        .sidebar { overflow-y: auto; overflow-x: hidden; }
        .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 999; }
        @media(max-width:991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); box-shadow: 4px 0 24px rgba(0,0,0,.3); }
            .sidebar-backdrop.show { display: block; }
            .main-content { margin-left: 0 !important; }
        }
        @media(max-width:575px) {
            .user-name-label { display: none !important; }
            .navbar-top { padding: .5rem 1rem; }
            .main-content { padding: 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-shop"></i> DIKAPOS</h5>
        <small>Sistem Point of Sale</small>
    </div>
    <div class="p-2 mt-2">
        @if(auth()->user()->isAdmin())
        <small class="text-muted px-3 d-block mb-1" style="font-size:10px;text-transform:uppercase;letter-spacing:1px">Admin</small>
        <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.menus.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.menus*') ? 'active' : '' }}">
            <i class="bi bi-journal-richtext"></i> Kelola Menu
        </a>
        <a href="{{ route('admin.transaksi.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Data Transaksi
        </a>
        <a href="{{ route('admin.laporan.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Laporan
        </a>
        <hr class="border-secondary my-2">
        @endif

        <small class="text-muted px-3 d-block mb-1" style="font-size:10px;text-transform:uppercase;letter-spacing:1px">Kasir</small>
        <a href="{{ route('kasir.pos') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('kasir.pos*') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> Buat Transaksi
        </a>
        <a href="{{ route('kasir.transaksi.index') }}" class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('kasir.transaksi*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Saya
        </a>
    </div>
</div>

<div class="main-content">
    <div class="navbar-top d-flex align-items-center justify-content-between">
        <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="fw-semibold text-muted">@yield('page-title', 'Dashboard')</div>
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-{{ auth()->user()->isAdmin() ? 'warning text-dark' : 'primary' }}">
                {{ ucfirst(auth()->user()->role) }}
            </span>
            <span class="text-dark fw-medium user-name-label">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="closeSidebar()"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var isOpen = sidebar.classList.contains('open');
    if (isOpen) { closeSidebar(); } else {
        sidebar.classList.add('open');
        backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarBackdrop').classList.remove('show');
    document.body.style.overflow = '';
}
// Close sidebar when nav link clicked on mobile
document.querySelectorAll('.sidebar .nav-link').forEach(function(link) {
    link.addEventListener('click', function() {
        if (window.innerWidth < 992) closeSidebar();
    });
});
// Close on resize to desktop
window.addEventListener('resize', function() {
    if (window.innerWidth >= 992) closeSidebar();
});
</script>
@stack('scripts')
</body>
</html>
