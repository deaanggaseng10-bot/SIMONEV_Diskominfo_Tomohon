<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMONEV Diskominfo Tomohon</title>
    
    <!-- AOS CSS & Fonts -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ time() }}">
</head>
<body>
@php
    $u = auth()->user();
    $rute = request()->route() ? request()->route()->getName() : '';
    
    $pageTitles = [
        'kegiatan.index' => ['title' => 'Daftar Kegiatan', 'icon' => 'bi-calendar-event-fill', 'desc' => 'Kelola dan pantau seluruh kegiatan yang ada di sistem SIMONEV.'],
        'target.index'   => ['title' => 'Target Kegiatan', 'icon' => 'bi-crosshair', 'desc' => 'Indikator dan nilai target yang harus dicapai tiap kegiatan.'],
        'progres.index'  => ['title' => 'Monitoring Progres', 'icon' => 'bi-speedometer2', 'desc' => 'Catatan progres berkala kegiatan berdasarkan tanggal dan persentase.'],
        'realisasi.index'=> ['title' => 'Realisasi Kegiatan', 'icon' => 'bi-card-checklist', 'desc' => 'Pencatatan capaian nyata terhadap tiap indikator target beserta serapan anggarannya.'],
        'evaluasi.index' => ['title' => 'Evaluasi Kegiatan', 'icon' => 'bi-clipboard-data', 'desc' => 'Perbandingan target dengan realisasi pada setiap kegiatan.'],
        'dokumentasi.index' => ['title' => 'Dokumentasi Kegiatan', 'icon' => 'bi-folder2-open', 'desc' => 'Galeri foto dan file pendukung pelaksanaan kegiatan.'],
        'laporan.index'  => ['title' => 'Laporan & Rekapitulasi', 'icon' => 'bi-file-earmark-bar-graph', 'desc' => 'Cetak dan ekspor ringkasan laporan evaluasi kegiatan.']
    ];
    $currentPage = $pageTitles[$rute] ?? null;
@endphp

@if ($u)
    <!-- Header Navigation Bar -->
    <header class="hd">
        <a href="{{ route('dashboard') }}" class="lg-brand">
            <i class="bi bi-shield-fill-check brand-shield-icon"></i>
            <div class="lg-brand-title">
                SIMONEV
                <small>KOTA TOMOHON</small>
            </div>
        </a>

        <nav class="nv">
            <a href="{{ route('dashboard') }}" class="{{ $rute == 'dashboard' ? 'on' : '' }}"><i class="bi bi-house-door-fill"></i> Dashboard</a>
            <a href="{{ route('kegiatan.index') }}" class="{{ str_contains($rute, 'kegiatan') ? 'on' : '' }}"><i class="bi bi-calendar-event"></i> Kegiatan</a>
            <a href="{{ route('target.index') }}" class="{{ str_contains($rute, 'target') ? 'on' : '' }}"><i class="bi bi-crosshair"></i> Target</a>
            <a href="{{ route('progres.index') }}" class="{{ str_contains($rute, 'progres') ? 'on' : '' }}"><i class="bi bi-speedometer2"></i> Progres</a>
            <a href="{{ route('realisasi.index') }}" class="{{ str_contains($rute, 'realisasi') ? 'on' : '' }}"><i class="bi bi-card-checklist"></i> Realisasi</a>
            <a href="{{ route('evaluasi.index') }}" class="{{ str_contains($rute, 'evaluasi') ? 'on' : '' }}"><i class="bi bi-clipboard-data"></i> Evaluasi</a>
            <a href="{{ route('dokumentasi.index') }}" class="{{ str_contains($rute, 'dokumentasi') ? 'on' : '' }}"><i class="bi bi-folder2-open"></i> Dokumentasi</a>
            <a href="{{ route('laporan.index') }}" class="{{ str_contains($rute, 'laporan') ? 'on' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
        </nav>

        <div class="user-profile">
            <div class="notif-wrapper">
                <i class="bi bi-bell-fill notif-icon"></i>
                <span class="notif-badge">2</span>
            </div>

            <div class="nav-divider"></div>

            <div class="profile-box">
                <div class="avatar-circle">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="user-info">
                    <strong>{{ $u->name ?? $u->nama ?? 'Administrator SIMONEV' }}</strong>
                    <small>{{ ucfirst($u->role ?? 'administrator') }}</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">KELUAR</button>
            </form>
        </div>
    </header>
@endif

<main class="main-container">
    @if ($u && $rute != 'dashboard' && $currentPage)
        <!-- Banner Header Khusus Halaman Sekunder -->
        <div class="subpage-banner" data-aos="fade-down">
            <div class="subpage-banner-content">
                <div class="subpage-icon-box">
                    <i class="bi {{ $currentPage['icon'] }}"></i>
                </div>
                <div class="subpage-text">
                    <div class="subpage-breadcrumb">SIMONEV / {{ ucfirst(explode('.', $rute)[0]) }}</div>
                    <h1>{{ $currentPage['title'] }}</h1>
                    <p>{{ $currentPage['desc'] }}</p>
                </div>
            </div>
            <div class="subpage-slogan">
                Bersama<br><span>Menuju Tomohon Digital</span>
            </div>
        </div>
    @endif

    @yield('content')
</main>

@if ($u)
    <!-- Footer Unima Style (Gradasi Ungu/Biru) -->
    <footer class="ft-unima-style">
        <div class="ft-container">
            <div class="ft-col ft-brand-col">
                <div class="ft-logo-box">
                    <i class="bi bi-shield-fill-check" style="font-size: 32px; color: #FFFFFF;"></i>
                    <div class="ft-brand-text">
                        <h3>Dinas Komunikasi dan Informatika</h3>
                        <h4>Kota Tomohon</h4>
                    </div>
                </div>
                <p class="ft-address">
                    Jl. Raya Tomohon, Paslaten Satu, Kec. Tomohon Timur,<br>
                    Kota Tomohon, Sulawesi Utara.
                </p>
                <p class="ft-email">Email: diskominfo@tomohon.go.id</p>
            </div>

            <div class="ft-col">
                <h5>Navigasi Utama</h5>
                <ul>
                    <li><a href="{{ route('dashboard') }}"><i class="bi bi-chevron-right"></i> Dashboard</a></li>
                    <li><a href="{{ route('kegiatan.index') }}"><i class="bi bi-chevron-right"></i> Daftar Kegiatan</a></li>
                    <li><a href="{{ route('target.index') }}"><i class="bi bi-chevron-right"></i> Target Indikator</a></li>
                    <li><a href="{{ route('progres.index') }}"><i class="bi bi-chevron-right"></i> Monitoring Progres</a></li>
                </ul>
            </div>

            <div class="ft-col">
                <h5>Evaluasi & Laporan</h5>
                <ul>
                    <li><a href="{{ route('realisasi.index') }}"><i class="bi bi-chevron-right"></i> Realisasi Capaian</a></li>
                    <li><a href="{{ route('evaluasi.index') }}"><i class="bi bi-chevron-right"></i> Evaluasi Kinerja</a></li>
                    <li><a href="{{ route('dokumentasi.index') }}"><i class="bi bi-chevron-right"></i> Dokumentasi</a></li>
                    <li><a href="{{ route('laporan.index') }}"><i class="bi bi-chevron-right"></i> Laporan Akhir</a></li>
                </ul>
            </div>

            <div class="ft-col">
                <h5>Peta Situs & Sosial</h5>
                <p class="ft-desc">Temukan tautan penting lainnya dan ikuti portal informasi resmi Pemkot Tomohon:</p>
                <div class="ft-socials">
                    <a href="#"><i class="bi bi-globe"></i> tomohon.go.id</a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="ft-bottom-bar">
            © 2026 Dinas Komunikasi dan Informatika Kota Tomohon · SIMONEV Digital System
        </div>
    </footer>
@endif

<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 40 });
</script>

</body>
</html>