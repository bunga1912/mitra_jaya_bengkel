<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Mitra Jaya Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
    <style>
        body { background: #f4f6fb; }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #1a1a2e;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-logo span {
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }
        .sidebar-logo small {
            display: block;
            font-size: 11px;
            color: rgba(255,255,255,0.4);
        }
        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .sidebar-nav .nav-label {
            font-size: 10px;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 4px;
        }
        .sidebar-nav .nav-link {
            color: rgba(255,255,255,0.6);
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 2px;
            transition: all .2s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar-nav .nav-link.active { background: #e63946; color: #fff; }
        .sidebar-user {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-user .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: #e63946;
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-user .name { font-size: 13px; color: #fff; font-weight: 500; }
        .sidebar-user .role { font-size: 11px; color: rgba(255,255,255,0.4); }
        .main-content { margin-left: 240px; min-height: 100vh; }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }
        .topbar .page-title { font-size: 16px; font-weight: 600; margin: 0; }
        .topbar .page-sub { font-size: 12px; color: #adb5bd; margin: 0; }
        .content-area { padding: 24px; }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e9ecef;
            transition: box-shadow .2s;
        }
        .stat-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
        .stat-card .stat-icon {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }
        .stat-card .stat-value { font-size: 26px; font-weight: 700; margin: 0; }
        .stat-card .stat-label { font-size: 13px; color: #6c757d; margin: 0; }
        .stat-card .stat-change { font-size: 12px; margin-top: 4px; }
        .card-custom {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            overflow: hidden;
        }
        .card-custom .card-header-custom {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f3f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-custom .card-header-custom h6 { margin: 0; font-weight: 600; font-size: 14px; }
        .badge-status {
            font-size: 11px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
        }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-dikerjakan { background: #fef3c7; color: #92400e; }
        .badge-antri { background: #dbeafe; color: #1e40af; }
        .antrian-item {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 8px;
            border-left: 3px solid transparent;
        }
        .antrian-selesai { background: #f0fdf4; border-color: #22c55e; }
        .antrian-dikerjakan { background: #fffbeb; border-color: #f59e0b; }
        .antrian-antri { background: #f8fafc; border-color: #cbd5e1; }
        .sse-badge {
            font-size: 10px;
            background: #d1fae5;
            color: #065f46;
            padding: 2px 8px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .sse-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #22c55e;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
            <div style="width:36px;height:36px;background:#e63946;border-radius:8px;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-tools text-white" style="font-size:18px"></i>
            </div>
            <div>
                <span>Mitra Jaya</span>
                <small>Bengkel</small>
            </div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-people"></i> Pengguna
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-car-front"></i> Kendaraan
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-clipboard-check"></i> Order Servis
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-box-seam"></i> Stok Sparepart
        </a>
        <a href="#" class="nav-link">
            <i class="bi bi-tag"></i> Tag Harga TNJ
        </a>
        <div class="nav-label mt-2">Laporan</div>
        <a href="#" class="nav-link">
            <i class="bi bi-bar-chart"></i> Laporan
        </a>
    </div>

    <div class="sidebar-user">
        <div class="avatar">{{ substr(session('user.nama', 'AD'), 0, 2) }}</div>
        <div>
            <div class="name">{{ session('user.nama', 'Admin') }}</div>
            <div class="role">Administrator</div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="main-content">
    <div class="topbar">
        <div>
            <p class="page-title">@yield('page-title', 'Dashboard')</p>
            <p class="page-sub">@yield('page-sub', 'Selamat datang di panel admin')</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-light border">
                <i class="bi bi-bell"></i>
            </button>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="content-area">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@stack('scripts')
</body>
</html>