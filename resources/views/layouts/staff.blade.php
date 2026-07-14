<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Staff - Puskesmas Balai Agung')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#1a7a4a; --primary-dark:#155c38; --sidebar:250px; }
        body { font-family:'Inter',sans-serif; background:#f4f6f9; }

        .sidebar {
            width:var(--sidebar); min-height:100vh;
            background:#1a1a2e; position:fixed;
            top:0; left:0; z-index:1000; overflow-y:auto;
        }
        .sidebar-brand { padding:20px; border-bottom:1px solid rgba(255,255,255,.08); }
        .sidebar-brand h6 { color:#fff; font-weight:700; margin:0; font-size:.9rem; }
        .sidebar-brand small { color:rgba(255,255,255,.4); font-size:.72rem; }

        .sidebar .nav-link {
            color:rgba(255,255,255,.6)!important; padding:9px 20px;
            font-size:.85rem; display:flex; align-items:center; gap:9px;
            border-left:3px solid transparent; transition:all .15s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color:#fff!important; background:rgba(26,122,74,.25);
            border-left-color:var(--primary);
        }
        .nav-section { padding:14px 20px 4px; font-size:.68rem; text-transform:uppercase; letter-spacing:1px; color:rgba(255,255,255,.25); }

        .main { margin-left:var(--sidebar); padding:24px; min-height:100vh; }
        .topbar { background:#fff; border-bottom:1px solid #e9ecef; margin:-24px -24px 24px; padding:12px 24px; display:flex; justify-content:space-between; align-items:center; }

        .card { border:none; border-radius:12px; box-shadow:0 1px 6px rgba(0,0,0,.06); }
        .card-header { background:#fff; border-bottom:1px solid #f0f0f0; border-radius:12px 12px 0 0!important; }
    </style>
    @yield('styles')
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <h6>🏥 Puskesmas Balai Agung</h6>
        <small>Portal Staff</small>
    </div>
    <nav class="py-2">
        <p class="nav-section">Menu Utama</p>
        <a href="{{ route('staff.dashboard') }}" class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="{{ route('staff.spm.index') }}" class="nav-link {{ request()->routeIs('staff.spm*') ? 'active' : '' }}">
            <i class="bi bi-clipboard-data"></i> Laporan SPM
        </a>
        <a href="{{ route('staff.files.index') }}" class="nav-link {{ request()->routeIs('staff.files*') ? 'active' : '' }}">
            <i class="bi bi-folder2-open"></i> Manajemen File
        </a>
        <a href="{{ route('staff.kunjungan.index') }}" class="nav-link {{ request()->routeIs('staff.kunjungan*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Input Kunjungan
        </a>

        @role('admin|promkes')
        <p class="nav-section">Konten Publik</p>
        <a href="{{ route('staff.news.index') }}" class="nav-link {{ request()->routeIs('staff.news*') ? 'active' : '' }}">
            <i class="bi bi-newspaper"></i> Kelola Berita
        </a>
        @endrole

        <p class="nav-section">Lainnya</p>
        <a href="{{ route('home') }}" target="_blank" class="nav-link">
            <i class="bi bi-globe"></i> Lihat Website
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent cursor-pointer">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </nav>
</div>

<div class="main">
    <div class="topbar">
        <span class="small text-muted"><i class="bi bi-house me-1"></i> Portal Staff</span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success">{{ auth()->user()->getRoleNames()->first() ?? 'staff' }}</span>
            <span class="small text-muted">{{ auth()->user()->name }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
