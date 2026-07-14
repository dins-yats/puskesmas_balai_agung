@extends('layouts.app')

@section('title', 'Beranda - Puskesmas Balai Agung')

@section('content')

<!-- HERO CAROUSEL -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide h-100" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner h-100">
            <div class="carousel-item active h-100" style="background:linear-gradient(135deg,#e8f5ee,#c8e6c9);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-6">
                            <h1 class="display-5 fw-bold mb-3">Pusat Kesehatan<br><span style="color:var(--primary)">Masyarakat Terpercaya</span></h1>
                            <p class="text-muted mb-4">Memberikan pelayanan kesehatan berkualitas untuk masyarakat Balai Agung dengan tenaga medis profesional.</p>
                            <div class="d-flex gap-3 flex-wrap">
                                <a href="{{ route('registration.create') }}" class="btn btn-primary-custom">Daftar Sekarang</a>
                                <a href="{{ route('layanan') }}" class="btn btn-outline-custom">Lihat Layanan</a>
                            </div>
                        </div>
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="info-card">
                                        <div class="info-card-icon bg-success bg-opacity-10"><i class="bi bi-calendar-check text-success"></i></div>
                                        <div class="fw-bold">Buka Setiap Hari</div>
                                        <small class="text-muted">Senin–Jumat, 08.00–16.00</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-card">
                                        <div class="info-card-icon bg-primary bg-opacity-10"><i class="bi bi-people text-primary"></i></div>
                                        <div class="fw-bold">{{ number_format($totalPatients) }}+</div>
                                        <small class="text-muted">Pasien Terlayani</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-card">
                                        <div class="info-card-icon bg-danger bg-opacity-10"><i class="bi bi-heart-pulse text-danger"></i></div>
                                        <div class="fw-bold">12 Divisi</div>
                                        <small class="text-muted">Layanan Kesehatan</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="info-card">
                                        <div class="info-card-icon bg-warning bg-opacity-10"><i class="bi bi-shield-check text-warning"></i></div>
                                        <div class="fw-bold">5 Cluster</div>
                                        <small class="text-muted">Program Kesehatan</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item h-100" style="background:linear-gradient(135deg,#e3f2fd,#bbdefb);">
                <div class="container h-100 d-flex align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-5 fw-bold mb-3">Daftar Online,<br><span style="color:#0d6efd">Tanpa Antri Panjang</span></h1>
                        <p class="text-muted mb-4">Daftar kunjungan dari rumah dan datang sesuai jadwal. Hemat waktu, lebih nyaman.</p>
                        <a href="{{ route('registration.create') }}" class="btn btn-primary-custom">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="carousel-item h-100" style="background:linear-gradient(135deg,#fce4ec,#f8bbd0);">
                <div class="container h-100 d-flex align-items-center">
                    <div class="col-lg-6">
                        <h1 class="display-5 fw-bold mb-3">Kesehatan Ibu<br><span style="color:#e91e63">& Anak Kami Jaga</span></h1>
                        <p class="text-muted mb-4">Program KIA, imunisasi, dan gizi untuk generasi sehat Balai Agung.</p>
                        <a href="{{ route('layanan') }}" class="btn btn-primary-custom">Lihat Program</a>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- LAYANAN -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Kami</h2>
            <p class="section-subtitle">Berbagai layanan kesehatan berkualitas untuk masyarakat</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-heart-pulse','color'=>'success','name'=>'Poli Umum','desc'=>'Konsultasi dan pemeriksaan kesehatan rutin'],
                ['icon'=>'bi-person-heart','color'=>'danger','name'=>'KIA','desc'=>'Pemeriksaan kesehatan ibu dan anak'],
                ['icon'=>'bi-capsule','color'=>'primary','name'=>'Imunisasi','desc'=>'Program vaksinasi untuk bayi dan anak'],
                ['icon'=>'bi-prescription2','color'=>'warning','name'=>'Farmasi','desc'=>'Layanan obat-obatan berkualitas'],
                ['icon'=>'bi-activity','color'=>'info','name'=>'Laboratorium','desc'=>'Pemeriksaan laboratorium lengkap'],
                ['icon'=>'bi-emoji-smile','color'=>'secondary','name'=>'Poli Gigi','desc'=>'Perawatan kesehatan gigi dan mulut'],
            ] as $s)
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon bg-{{ $s['color'] }} bg-opacity-10">
                        <i class="bi {{ $s['icon'] }} text-{{ $s['color'] }}"></i>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $s['name'] }}</h6>
                    <p class="text-muted small mb-0">{{ $s['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BERITA -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="section-title">Berita & Informasi</h2>
                <p class="section-subtitle mb-0">Informasi terkini dari Puskesmas Balai Agung</p>
            </div>
            <a href="{{ route('news.index') }}" class="btn btn-outline-custom btn-sm">Semua Berita</a>
        </div>
        <div class="row g-4">
            @forelse($latestNews as $news)
            <div class="col-md-4">
                <div class="news-card">
                    <div style="height:160px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                        @if($news->image)
                            <img src="{{ asset('storage/'.$news->image) }}" class="w-100 h-100" style="object-fit:cover;">
                        @else
                            <i class="bi bi-newspaper" style="font-size:2rem;color:#adb5bd;"></i>
                        @endif
                    </div>
                    <div class="p-4">
                        <span class="badge" style="background:var(--primary-light);color:var(--primary);">Berita</span>
                        <h6 class="fw-bold mt-2 mb-1">{{ $news->title }}</h6>
                        <p class="text-muted small">{{ Str::limit(strip_tags($news->content), 80) }}</p>
                        <a href="{{ route('news.show', $news->slug) }}" class="small fw-bold" style="color:var(--primary);">Baca →</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-4">
                <i class="bi bi-newspaper fs-1"></i>
                <p class="mt-2">Belum ada berita.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Daftar Kunjungan Online</h2>
        <p class="mb-4 opacity-75">Hindari antrian panjang. Daftar sekarang dari rumah dan datang sesuai jadwal.</p>
        <a href="{{ route('registration.create') }}" class="btn btn-light px-4 py-2 fw-bold" style="border-radius:8px;color:var(--primary);">
            <i class="bi bi-calendar-plus me-2"></i>Daftar Sekarang
        </a>
    </div>
</section>

@endsection
