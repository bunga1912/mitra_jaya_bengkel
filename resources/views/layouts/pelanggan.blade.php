<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Mitra Jaya Bengkel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6fb; font-family:'Segoe UI',sans-serif; }
        .sidebar { width:220px; min-height:100vh; background:linear-gradient(180deg,#3c1053,#6a0572); position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:100; }
        .sidebar-logo { padding:20px 16px; border-bottom:1px solid rgba(255,255,255,0.08); }
        .sidebar-logo span { font-size:16px; font-weight:700; color:#fff; }
        .sidebar-logo small { display:block; font-size:10px; color:rgba(255,255,255,0.4); }
        .sidebar-nav { padding:14px 10px; flex:1; }
        .sidebar-nav .nav-link { color:rgba(255,255,255,0.6); border-radius:8px; padding:9px 12px; font-size:13px; display:flex; align-items:center; gap:10px; margin-bottom:2px; transition:all .2s; }
        .sidebar-nav .nav-link:hover, .sidebar-nav .nav-link.active { background:rgba(255,255,255,0.1); color:#fff; }
        .sidebar-user { padding:14px 16px; border-top:1px solid rgba(255,255,255,0.08); display:flex; align-items:center; gap:10px; }
        .sidebar-user .avatar { width:32px; height:32px; border-radius:50%; background:#6a0572; color:#fff; font-size:11px; font-weight:700; display:flex; align-items:center; justify-content:center; }
        .sidebar-user .name { font-size:12px; color:#fff; font-weight:500; }
        .sidebar-user .role { font-size:10px; color:rgba(255,255,255,0.4); }
        .main-content { margin-left:220px; min-height:100vh; }
        .topbar { background:#fff; border-bottom:1px solid #e9ecef; padding:14px 24px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:99; }
        .content-area { padding:24px; }
        .card-custom { background:#fff; border-radius:12px; border:1px solid #e9ecef; overflow:hidden; }
        .card-header-custom { padding:14px 18px; border-bottom:1px solid #f1f3f5; display:flex; align-items:center; justify-content:space-between; }
        .card-header-custom h6 { margin:0; font-weight:600; font-size:14px; }
        .badge-selesai { background:#d1fae5; color:#065f46; font-size:11px; padding:3px 10px; border-radius:20px; }
        .badge-dikerjakan { background:#fef3c7; color:#92400e; font-size:11px; padding:3px 10px; border-radius:20px; }
        .badge-antri { background:#dbeafe; color:#1e40af; font-size:11px; padding:3px 10px; border-radius:20px; }
        .sse-dot { width:6px; height:6px; border-radius:50%; background:#22c55e; animation:pulse 1.5s infinite; display:inline-block; }
        @keyframes pulse { 0%,100%{opacity:1}50%{opacity:.3} }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
            <div style="width:32px;height:32px;background:#6a0572;border-radius:8px;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-person text-white" style="font-size:15px"></i>
            </div>
            <div>
                <span>Mitra Jaya</span>
                <small>Portal Pelanggan</small>
            </div>
        </div>
    </div>
    <div class="sidebar-nav">
        <a href="{{ route('pelanggan.dashboard') }}" class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house"></i> Beranda
        </a>
        <a href="{{ route('pelanggan.antrian') }}" class="nav-link {{ request()->routeIs('pelanggan.antrian') ? 'active' : '' }}">
            <i class="bi bi-list-ol"></i> Antrian Live
        </a>
        <a href="{{ route('pelanggan.geolocation') }}" class="nav-link {{ request()->routeIs('pelanggan.geolocation') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Kirim Lokasi
        </a>
        <a href="{{ route('pelanggan.riwayat') }}" class="nav-link {{ request()->routeIs('pelanggan.riwayat') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Riwayat Servis
        </a>
    </div>
    <div class="sidebar-user">
        <div class="avatar">{{ substr(session('user.nama','PL'),0,2) }}</div>
        <div>
            <div class="name">{{ session('user.nama','Pelanggan') }}</div>
            <div class="role">Pelanggan</div>
        </div>
    </div>
</div>
<div class="main-content">
    <div class="topbar">
        <div>
            <p style="font-size:16px;font-weight:600;margin:0">@yield('page-title')</p>
            <p style="font-size:12px;color:#adb5bd;margin:0">@yield('page-sub')</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>
    <div class="content-area">@yield('content')</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@stack('scripts')
</body>
</html>