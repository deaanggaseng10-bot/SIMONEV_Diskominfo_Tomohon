@php
    $__rawNavRole = strtolower(trim((string) (auth()->user()->role ?? '')));
    $__navRole = match ($__rawNavRole) {
        'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
        'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
        'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
        default => str_replace(' ', '_', $__rawNavRole),
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMONEV Diskominfo Tomohon</title>

    <!-- CSS Bootstrap Resmi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS CSS & Fonts -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ time() }}">

    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            margin: 0;
        }

        .sidebar-vertical {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 260px;
            background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(29, 78, 216, 0.90) 100%), url('{{ asset("images/tomohon2.png") }}') !important;
            background-size: cover !important;
            background-position: center bottom !important;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .sidebar-brand {
            padding: 1.25rem 1rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(15, 23, 42, 0.5);
            color: white;
        }
        .sidebar-brand img {
            width: 44px !important;
            height: 44px !important;
            object-fit: contain;
            margin-right: 0.75rem;
            background: white;
            padding: 2px;
            border-radius: 6px;
        }
        .sidebar-brand-text h4 {
            font-size: 1.2rem !important;
            font-weight: 800;
            margin: 0;
            line-height: 1.2;
            letter-spacing: 0.5px;
            color: #ffffff;
        }
        .sidebar-brand-text small {
            font-size: 0.78rem !important;
            opacity: 0.85;
            letter-spacing: 0.8px;
            font-weight: 600;
            color: #cbd5e1;
        }

        .sidebar-menu {
            flex-grow: 1;
            padding: 1rem 0;
            overflow-y: auto;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
            margin: 0.2rem 0.75rem;
            border-radius: 0.35rem;
        }
        .sidebar-menu a i {
            font-size: 1.1rem;
            margin-right: 0.75rem;
            color: #93c5fd;
        }
        .sidebar-menu a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .sidebar-menu a.on {
            color: #ffffff;
            background-color: rgba(37, 99, 235, 0.8);
            border-left-color: #60a5fa;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(15, 23, 42, 0.6);
        }
        .profile-clickable:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.35rem;
        }

        .main-content-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            width: calc(100% - 260px);
        }

        .banner-mountain-bg {
            position: relative;
            background-image: url('{{ asset("images/tomohon2.png") }}') !important;
            background-size: cover !important;
            background-position: center 60% !important;
            background-repeat: no-repeat !important;
            min-height: 160px;
            overflow: hidden;
        }
        .banner-mountain-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.55);
            z-index: 1;
        }
        .banner-mountain-bg > * {
            position: relative;
            z-index: 2;
        }

        .ft-unima-style {
            position: relative;
            background-image: url('{{ asset("images/tomohon2.png") }}') !important;
            background-size: cover !important;
            background-position: center bottom !important;
            background-repeat: no-repeat !important;
            padding-top: 40px;
            padding-bottom: 20px;
        }
        .ft-unima-style::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(15, 23, 42, 0.70);
            z-index: 1;
        }
        .ft-unima-style .ft-container,
        .ft-unima-style .ft-bottom-bar {
            position: relative;
            z-index: 2;
        }

        @media (max-width: 768px) {
            .sidebar-vertical {
                width: 100%;
                position: relative;
                height: auto;
                bottom: auto;
            }
            .main-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
@php
    $u = auth()->user();
    $rute = request()->route() ? request()->route()->getName() : '';
    $roleBadgeText = match ($__navRole) {
        'administrator' => 'Administrator',
        'operator' => 'Operator Bidang',
        'pimpinan' => 'Pimpinan',
        default => ucwords(str_replace('_', ' ', $__navRole ?: 'Pengguna')),
    };
@endphp

@if ($u)
    <aside class="sidebar-vertical">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" onerror="this.style.display='none'">
            <div class="sidebar-brand-text">
                <h4>SIMONEV</h4>
                <small>KOTA TOMOHON</small>
            </div>
        </a>

        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="{{ str_starts_with($rute, 'dashboard') || request()->is('dashboard*') ? 'on' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            @if(\Illuminate\Support\Facades\Route::has('kegiatan.index'))
                <a href="{{ route('kegiatan.index') }}" class="{{ str_starts_with($rute, 'kegiatan.') || request()->is('kegiatan*') ? 'on' : '' }}">
                    <i class="bi bi-calendar-check"></i>
                    <span>Kegiatan</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('target.index'))
                <a href="{{ route('target.index') }}" class="{{ str_starts_with($rute, 'target.') || request()->is('target*') ? 'on' : '' }}">
                    <i class="bi bi-bullseye"></i>
                    <span>Target</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('progres.index'))
                <a href="{{ route('progres.index') }}" class="{{ str_starts_with($rute, 'progres.') || request()->is('progres*') ? 'on' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Progres</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('realisasi.index'))
                <a href="{{ route('realisasi.index') }}" class="{{ str_starts_with($rute, 'realisasi.') || request()->is('realisasi*') ? 'on' : '' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Realisasi</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('evaluasi.index'))
                <a href="{{ route('evaluasi.index') }}" class="{{ str_starts_with($rute, 'evaluasi.') || request()->is('evaluasi*') ? 'on' : '' }}">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Evaluasi</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('dokumentasi.index'))
                <a href="{{ route('dokumentasi.index') }}" class="{{ str_starts_with($rute, 'dokumentasi.') || request()->is('dokumentasi*') ? 'on' : '' }}">
                    <i class="bi bi-folder2-open"></i>
                    <span>Dokumentasi</span>
                </a>
            @endif

            @if(\Illuminate\Support\Facades\Route::has('laporan.index'))
                <a href="{{ route('laporan.index') }}" class="{{ str_starts_with($rute, 'laporan.') || request()->is('laporan*') ? 'on' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    <span>Laporan</span>
                </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center mb-2 px-1 py-1 profile-clickable text-white">
                <i class="bi bi-person-circle fs-4 me-2 text-info"></i>
                <div class="overflow-hidden">
                    <div class="fw-bold small text-truncate">{{ $u->name ?? 'Administrator SIMONEV' }}</div>
                    <div class="text-white-50" style="font-size: 0.72rem;">{{ $roleBadgeText }}</div>
                </div>
            </div>
            @if(\Illuminate\Support\Facades\Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">KELUAR</button>
                </form>
            @endif
        </div>
    </aside>
@endif

<div class="{{ $u ? 'main-content-wrapper' : 'min-vh-100 d-flex flex-column' }}">
    <main class="flex-grow-1 p-3">
        @yield('content')
    </main>

    @if ($u)
        <footer class="ft-unima-style mt-auto">
            <div class="ft-container">
                <div class="ft-col ft-brand-col">
                    <div class="ft-logo-box d-flex align-items-center mb-3">
                        <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="width: 48px; height: 48px; object-fit: contain; margin-right: 12px; background: white; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
                        <div class="ft-brand-text">
                            <h3 class="mb-0 fs-6 fw-bold text-white">Dinas Komunikasi dan Informatika</h3>
                            <h4 class="mb-0 text-white-50 small">Kota Tomohon</h4>
                        </div>
                    </div>
                    <p class="ft-address text-white-50">
                        Jl. Raya Tomohon, Paslaten Satu, Kec. Tomohon Timur,<br>
                        Kota Tomohon, Sulawesi Utara.
                    </p>
                    <p class="ft-email text-white-50">Email: diskominfo@tomohon.go.id</p>
                </div>

                <div class="ft-col">
                    <h5 class="text-white">Navigasi Utama</h5>
                    <ul>
                        <li><a href="{{ route('dashboard') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Dashboard</a></li>
                        @if(\Illuminate\Support\Facades\Route::has('kegiatan.index'))
                            <li><a href="{{ route('kegiatan.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Daftar Kegiatan</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('target.index'))
                            <li><a href="{{ route('target.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Target Indikator</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('progres.index'))
                            <li><a href="{{ route('progres.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Monitoring Progres</a></li>
                        @endif
                    </ul>
                </div>

                <div class="ft-col">
                    <h5 class="text-white">Evaluasi & Laporan</h5>
                    <ul>
                        @if(\Illuminate\Support\Facades\Route::has('realisasi.index'))
                            <li><a href="{{ route('realisasi.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Realisasi Capaian</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('evaluasi.index'))
                            <li><a href="{{ route('evaluasi.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Evaluasi Kinerja</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('dokumentasi.index'))
                            <li><a href="{{ route('dokumentasi.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Dokumentasi</a></li>
                        @endif
                        @if(\Illuminate\Support\Facades\Route::has('laporan.index'))
                            <li><a href="{{ route('laporan.index') }}" class="text-white-50 text-decoration-none"><i class="bi bi-chevron-right"></i> Laporan Akhir</a></li>
                        @endif
                    </ul>
                </div>

                <div class="ft-col">
                    <h5 class="text-white">Peta Situs & Sosial</h5>
                    <p class="ft-desc text-white-50">Temukan tautan penting lainnya dan ikuti portal informasi resmi Pemkot Tomohon:</p>

                    <div class="d-flex flex-column gap-2">
                        <a href="https://tomohon.go.id" target="_blank" class="text-white text-decoration-none d-flex align-items-center mb-1">
                            <i class="bi bi-globe me-2"></i> tomohon.go.id
                        </a>
                        <div class="mt-1">
                            <a href="https://www.instagram.com/linaavelle?psln=MXJnZGp5azg2dXlneg%3D%3D&utm_source=qr" target="_blank" class="text-white text-decoration-none fw-semibold">by masyelina anggaseng</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ft-bottom-bar text-white-50">
                © 2026 Dinas Komunikasi dan Informatika Kota Tomohon · SIMONEV Digital System
            </div>
        </footer>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 40 });
</script>

</body>
</html>