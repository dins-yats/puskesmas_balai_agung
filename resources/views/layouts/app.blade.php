<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Puskesmas Balai Agung')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#1a7a4a; --primary-dark:#155c38; --primary-light:#e8f5ee; }
        body { font-family:'Inter',sans-serif; }

        .topbar { background:var(--primary); color:#fff; font-size:.83rem; padding:6px 0; }

        .navbar { box-shadow:0 1px 8px rgba(0,0,0,.06); }
        .nav-link { color:#333!important; font-weight:500; font-size:.9rem; }
        .nav-link:hover { color:var(--primary)!important; }
        .btn-portal { background:var(--primary); color:#fff!important; border-radius:6px; font-size:.85rem; padding:6px 16px; border:none; }
        .btn-portal:hover { background:var(--primary-dark); }

        /* hero */
        .hero-section { position:relative; height:520px; overflow:hidden; }
        .hero-section .carousel,.hero-section .carousel-inner,.hero-section .carousel-item { height:100%; }
        .hero-section .carousel-item { display:flex; align-items:center; }

        /* cards */
        .info-card { border:1px solid #e9ecef; border-radius:12px; padding:20px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,.05); transition:transform .2s; }
        .info-card:hover { transform:translateY(-2px); }
        .info-card-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.3rem; margin-bottom:10px; }

        .service-card { border:1px solid #e9ecef; border-radius:12px; padding:24px; background:#fff; transition:all .2s; height:100%; }
        .service-card:hover { border-color:var(--primary); box-shadow:0 4px 16px rgba(26,122,74,.12); }
        .service-icon { width:52px; height:52px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:14px; }

        .news-card { border:1px solid #e9ecef; border-radius:12px; overflow:hidden; transition:all .2s; height:100%; }
        .news-card:hover { box-shadow:0 4px 16px rgba(0,0,0,.1); transform:translateY(-2px); }

        .section-title { font-weight:700; font-size:1.8rem; color:#1a1a2e; }
        .section-subtitle { color:#6c757d; font-size:.95rem; }

        .btn-primary-custom { background:var(--primary); border-color:var(--primary); color:#fff; border-radius:8px; padding:10px 24px; font-weight:500; }
        .btn-primary-custom:hover { background:var(--primary-dark); border-color:var(--primary-dark); color:#fff; }
        .btn-outline-custom { border:2px solid var(--primary); color:var(--primary); border-radius:8px; padding:10px 24px; font-weight:500; background:transparent; }
        .btn-outline-custom:hover { background:var(--primary); color:#fff; }

        footer { background:#1a1a2e; color:#adb5bd; }
        footer a { color:#adb5bd; text-decoration:none; }
        footer a:hover { color:#fff; }
    </style>
    @yield('styles')
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="container d-flex justify-content-between flex-wrap gap-1">
        <span><i class="bi bi-telephone me-1"></i>(0711) 000-0000</span>
        <span><i class="bi bi-geo-alt me-1"></i>Jl. Kesehatan No.1, Balai Agung, Sumatera Selatan</span>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <div style="width:40px;height:40px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <span style="color:#fff;font-weight:700;font-size:1.1rem;">P</span>
            </div>
            <div>
                <div style="font-weight:700;color:var(--primary);font-size:1rem;">Puskesmas Balai Agung</div>
                <div style="font-size:.72rem;color:#6c757d;">Melayani dengan Hati</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('layanan') ? 'fw-semibold' : '' }}" href="{{ route('layanan') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('news*') ? 'fw-semibold' : '' }}" href="{{ route('news.index') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('statistik') ? 'fw-semibold' : '' }}" href="{{ route('statistik') }}">Statistik</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('registration*') ? 'fw-semibold' : '' }}" href="{{ route('registration.create') }}">Daftar Online</a></li>
            </ul>
            <a href="{{ route('staff.dashboard') }}" class="btn btn-portal ms-2">
                <i class="bi bi-grid me-1"></i>Portal Staff
            </a>
        </div>
    </div>
</nav>

@yield('content')

<!-- FOOTER -->
<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Puskesmas Balai Agung</h6>
                <p class="small">Pusat Kesehatan Masyarakat yang melayani dengan hati untuk masyarakat Balai Agung dan sekitarnya.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Layanan</h6>
                <ul class="list-unstyled small">
                    <li><a href="#">Poli Umum</a></li>
                    <li><a href="#">Poli Gigi</a></li>
                    <li><a href="#">KIA</a></li>
                    <li><a href="#">Laboratorium</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white fw-bold mb-3">Kontak</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-telephone me-2"></i>(0711) 000-0000</li>
                    <li><i class="bi bi-envelope me-2"></i>info@puskesmasbalaiagung.go.id</li>
                    <li><i class="bi bi-clock me-2"></i>Senin–Jumat: 08.00–16.00</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">© {{ date('Y') }} Puskesmas Balai Agung. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
