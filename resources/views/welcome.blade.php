<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMONEV Diskominfo Kota Tomohon</title>
    
    <!-- Google Fonts & Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background-color: #EBF2FA;
            color: #1E293B;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* HEADER / NAVBAR PUTIH BERSIH ELEGAN */
        .landing-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 48px;
            background: #FFFFFF !important;
            border-bottom: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .landing-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .landing-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .landing-brand-text h2 {
            font-size: 16px;
            font-weight: 800;
            color: #0F172A !important;
            line-height: 1.1;
        }

        .landing-brand-text h3 {
            font-size: 12px;
            font-weight: 800;
            color: #2563EB !important;
            letter-spacing: 0.5px;
        }

        .header-auth-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* TOMBOL LOGIN (BLUE) */
        .btn-nav-login {
            background: #2563EB;
            color: #FFFFFF !important;
            padding: 10px 24px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
            transition: all 0.3s ease;
            border: none;
        }

        .btn-nav-login:hover {
            transform: translateY(-2px);
            background: #1D4ED8;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
        }

        /* TOMBOL DAFTAR (SECONDARY) */
        .btn-nav-register {
            background: #F1F5F9;
            color: #1E293B !important;
            padding: 10px 22px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #CBD5E1;
            transition: all 0.3s ease;
        }

        .btn-nav-register:hover {
            transform: translateY(-2px);
            background: #E2E8F0;
            color: #0F172A !important;
        }

        /* HERO SECTION */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 120px 24px 60px 24px;
            background: linear-gradient(rgba(15, 23, 42, 0.35), rgba(15, 23, 42, 0.55)), 
                        url('{{ asset("images/Gedung Diskominfo Tomohon dalam Harmoni Digital.png") }}') center/cover no-repeat fixed;
            color: #FFFFFF;
            position: relative;
        }

        .hero-content {
            max-width: 900px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 22px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 30px;
            color: #FFFFFF !important; /* TEKS PUTIH */
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 24px;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 20px;
            color: #FFFFFF;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
            letter-spacing: -0.5px;
        }

        .hero-subtitle {
            font-size: 18px;
            color: #F1F5F9;
            margin: 0 auto;
            max-width: 740px;
            font-weight: 500;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
        }

        /* SECTION WRAPPER LIGHT THEME */
        .section-container {
            padding: 90px 48px;
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-title-box {
            text-align: center;
            margin-bottom: 54px;
        }

        .section-tag {
            color: #2563EB;
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }

        .section-title {
            font-size: 32px;
            font-weight: 800;
            color: #0F172A;
        }

        /* FITUR UNGGULAN GRID */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
        }

        .feature-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 32px 28px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.12);
            border-color: #BFDBFE;
        }

        .feature-icon-box {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #E0EDFF;
            color: #2563EB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon-box {
            background: #2563EB;
            color: #FFFFFF;
            transform: scale(1.1);
        }

        .feature-card h3 {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 14px;
            color: #64748B;
            line-height: 1.6;
        }

        /* SEKSI PROFIL & STATISTIK */
        .about-section {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 56px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.02);
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 48px;
            align-items: center;
            margin-bottom: 90px;
        }

        .about-text h2 {
            font-size: 30px;
            font-weight: 800;
            color: #0F172A;
            margin-bottom: 16px;
            line-height: 1.3;
        }

        .about-text p {
            font-size: 15px;
            color: #475569;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .about-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .stat-box {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            padding: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-6px);
            background: #E0EDFF;
            border-color: #93C5FD;
        }

        .stat-box h4 {
            font-size: 32px;
            font-weight: 800;
            color: #2563EB;
            margin-bottom: 4px;
        }

        .stat-box p {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin: 0;
        }

        /* FOOTER UNIMA STYLE */
        .ft-unima-style {
            background: linear-gradient(135deg, #4F46E5 0%, #3B82F6 60%, #2563EB 100%);
            color: #FFFFFF;
            padding: 60px 48px 0 48px;
        }

        .ft-container {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
            padding-bottom: 40px;
        }

        .ft-logo-box {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .ft-brand-text h3 { font-size: 18px; font-weight: 800; margin: 0; color: #FFFFFF; }
        .ft-brand-text h4 { font-size: 14px; font-weight: 600; margin: 0; color: #FFFFFF; opacity: 0.9; }
        .ft-address { font-size: 13px; line-height: 1.6; opacity: 0.9; margin-bottom: 12px; }
        .ft-email { font-size: 13px; font-weight: 700; opacity: 0.95; }
        .ft-col h5 { font-size: 16px; font-weight: 800; margin-bottom: 20px; color: #FFFFFF; }
        .ft-col ul { list-style: none; }
        .ft-col ul li { margin-bottom: 10px; }
        .ft-col ul li a { font-size: 13px; opacity: 0.85; text-decoration: none; color: #FFFFFF; display: flex; align-items: center; gap: 6px; }
        .ft-desc { font-size: 13px; opacity: 0.9; line-height: 1.6; margin-bottom: 16px; }

        .ft-bottom-bar {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding: 20px;
            text-align: center;
            font-size: 13px;
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <!-- Header Navigation Bar Warna Putih Bersih -->
    <header class="landing-header">
        <a href="{{ url('/') }}" class="landing-brand">
            <img src="{{ asset('images/Kota Tomohon.jpeg') }}" 
                 alt="Logo Kota Tomohon" 
                 onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/8/82/Lambang_Kota_Tomohon.png/180px-Lambang_Kota_Tomohon.png';">
            <div class="landing-brand-text">
                <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>
                <h3>KOTA TOMOHON</h3>
            </div>
        </a>

        <div class="header-auth-buttons">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-nav-login">
                    <i class="bi bi-speedometer2"></i> DASHBOARD
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-nav-login">
                    <i class="bi bi-box-arrow-in-right"></i> LOGIN
                </a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-nav-register">
                        <i class="bi bi-person-plus-fill"></i> DAFTAR
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-register">
                        <i class="bi bi-person-plus-fill"></i> DAFTAR
                    </a>
                @endif
            @endauth
        </div>
    </header>

    <!-- Hero Section Utama -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="bi bi-shield-check"></i> SIMONEV V1.0 · DISKOMINFO KOTA TOMOHON
            </div>

            <h1 class="hero-title">
                Sistem Informasi Monitoring<br>dan Evaluasi Pelaksanaan Kegiatan
            </h1>

            <p class="hero-subtitle">
                Portal terpadu Dinas Komunikasi dan Informatika Kota Tomohon untuk mengelola, memantau progres, dan mengukur capaian target indikator kegiatan secara transparan, modern, dan akuntabel.
            </p>
        </div>
    </section>

    <!-- Seksi Content Utama -->
    <div class="section-container" id="fitur-unggulan">
        
        <!-- Seksi Fitur Unggulan -->
        <div class="section-title-box" data-aos="fade-up">
            <span class="section-tag">Modul Terintegrasi</span>
            <h2 class="section-title">Fitur & Layanan Utama SIMONEV</h2>
        </div>

        <div class="features-grid">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon-box">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <h3>Manajemen Kegiatan</h3>
                <p>Pendataan seluruh program dan kegiatan Dinas Komunikasi dan Informatika lengkap dengan jadwal periode serta pagu anggaran.</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon-box">
                    <i class="bi bi-crosshair"></i>
                </div>
                <h3>Target & Indikator</h3>
                <p>Penetapan target kuantitatif dan indikator kinerja utama yang terukur pada setiap unit kegiatan instansi.</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon-box">
                    <i class="bi bi-speedometer2"></i>
                </div>
                <h3>Monitoring Progres</h3>
                <p>Pencatatan real-time perkembangan pelaksanaan lapangan lengkap dengan persentase dan catatan kendala.</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-icon-box">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>
                <h3>Evaluasi & Capaian</h3>
                <p>Analisis perbandingan target versus realisasi fisik serta serapan anggaran secara otomatis dan sistematis.</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-icon-box">
                    <i class="bi bi-folder-symlink-fill"></i>
                </div>
                <h3>Dokumentasi Digital</h3>
                <p>Arsip foto kegiatan dan dokumen bukti fisik pelaksanaan yang tersimpan rapi dan aman di cloud server.</p>
            </div>

            <div class="feature-card" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-icon-box">
                    <i class="bi bi-printer-fill"></i>
                </div>
                <h3>Laporan Otomatis</h3>
                <p>Cetak rekapitulasi laporan evaluasi berkala secara siap pimpin dalam format PDF dan lembar kerja.</p>
            </div>
        </div>

        <!-- Seksi Profil & Statistik -->
        <div style="margin-top: 90px;">
            <div class="about-section" data-aos="zoom-in">
                <div class="about-text">
                    <h2>Mewujudkan Tata Kelola Pemerintahan Digital di Kota Tomohon</h2>
                    <p>Sistem Informasi Monitoring dan Evaluasi (SIMONEV) dikembangkan khusus untuk memastikan seluruh program kerja Dinas Komunikasi dan Informatika Kota Tomohon berjalan terarah, tepat waktu, dan memenuhi target kinerja daerah.</p>
                    <p>Sistem ini memberikan kemudahan bagi pimpinan dan pelaksana kegiatan dalam memantau statistik capaian secara akurat demi transparansi publik.</p>
                </div>

                <div class="about-stats">
                    <div class="stat-box">
                        <h4>100%</h4>
                        <p>Digitalisasi Data</p>
                    </div>
                    <div class="stat-box">
                        <h4>4 Bidang</h4>
                        <p>Terintegrasi</p>
                    </div>
                    <div class="stat-box">
                        <h4>Realtime</h4>
                        <p>Pembaruan Progres</p>
                    </div>
                    <div class="stat-box">
                        <h4>Transparan</h4>
                        <p>Akuntabel & Rapi</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer Unima Style -->
    <footer class="ft-unima-style">
        <div class="ft-container">
            <div class="ft-col">
                <div class="ft-logo-box">
                    <img src="{{ asset('images/Kota Tomohon.jpeg') }}" 
                         alt="Logo Tomohon" 
                         style="height: 36px; width: auto; object-fit: contain;" 
                         onerror="this.onerror=null; this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/8/82/Lambang_Kota_Tomohon.png/180px-Lambang_Kota_Tomohon.png';">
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
                <h5>Navigasi Layanan</h5>
                <ul>
                    <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right"></i> Login Sistem</a></li>
                    <li><a href="#fitur-unggulan"><i class="bi bi-chevron-right"></i> Fitur SIMONEV</a></li>
                </ul>
            </div>

            <div class="ft-col">
                <h5>Pemerintahan</h5>
                <ul>
                    <li><a href="https://tomohon.go.id" target="_blank"><i class="bi bi-chevron-right"></i> Portal Pemkot Tomohon</a></li>
                </ul>
            </div>

            <div class="ft-col">
                <h5>Visi & Misi</h5>
                <p class="ft-desc">Bersama Mewujudkan Kota Tomohon Maju, Berdaya Saing, dan Sejahtera Berbasis Teknologi Digital.</p>
            </div>
        </div>

        <div class="ft-bottom-bar">
            © 2026 Dinas Komunikasi dan Informatika Kota Tomohon · SIMONEV Digital System
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, offset: 50 });
    </script>
</body>
</html>