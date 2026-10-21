@extends('layouts.app')

@section('content')
<!-- Banner Hero Dashboard (Animasi Fade Down) -->
<div class="banner-container" data-aos="fade-down">
    <img src="{{ asset('images/banner_simonev_tomohon.png') }}" alt="Banner SIMONEV Kota Tomohon" class="banner-img">
</div>

<!-- Grid Ringkasan Statistik (Animasi Fade Up Berurutan) -->
<div class="stats-grid">
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-icon icon-blue">
            <i class="bi bi-calendar-event-fill"></i>
        </div>
        <div class="stat-info">
            <div class="label">Total Kegiatan</div>
            <div class="val">7</div>
            <div class="sub">tahun anggaran berjalan</div>
        </div>
        <i class="bi bi-chevron-right stat-arrow"></i>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-icon icon-cyan">
            <i class="bi bi-bullseye"></i>
        </div>
        <div class="stat-info">
            <div class="label">Rata-rata Capaian Target</div>
            <div class="val">53,07%</div>
            <div class="sub">dari seluruh kegiatan</div>
            <div class="mini-progress-bar"><div class="fill" style="width: 53.07%;"></div></div>
        </div>
        <i class="bi bi-chevron-right stat-arrow"></i>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-icon icon-green">
            <i class="bi bi-bag-check-fill"></i>
        </div>
        <div class="stat-info">
            <div class="label">Serapan Anggaran</div>
            <div class="val">50,32%</div>
            <div class="sub">Rp 775.000.000 dari Rp 1.540.000.000</div>
            <div class="mini-progress-bar"><div class="fill bg-green" style="width: 50.32%;"></div></div>
        </div>
        <i class="bi bi-chevron-right stat-arrow"></i>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
        <div class="stat-icon icon-orange">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <div class="stat-info">
            <div class="label">Perlu Perhatian</div>
            <div class="val">3</div>
            <div class="sub">kegiatan berkategori Kurang</div>
        </div>
        <i class="bi bi-chevron-right stat-arrow"></i>
    </div>

    <div class="stat-card" data-aos="fade-up" data-aos-delay="500">
        <div class="stat-icon icon-purple">
            <i class="bi bi-clock-fill"></i>
        </div>
        <div class="stat-info">
            <div class="label">Terlambat</div>
            <div class="val">1</div>
            <div class="sub">melewati tanggal selesai, belum selesai</div>
        </div>
        <i class="bi bi-chevron-right stat-arrow"></i>
    </div>
</div>

<!-- Kartu Utama: Daftar Kegiatan (Animasi Fade Up saat di-scroll) -->
<div class="content-card" data-aos="fade-up" data-aos-delay="200">
    <div class="card-title-bar">
        <div class="card-title-left">
            <div class="title-icon-box">
                <i class="bi bi-card-checklist"></i>
            </div>
            <h3>Daftar Kegiatan</h3>
        </div>
        <a href="{{ route('kegiatan.index') }}" class="btn-pill-more">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="tbl-modern">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Kegiatan</th>
                    <th>Bidang</th>
                    <th>Output</th>
                    <th>Capaian output</th>
                    <th>Serapan anggaran</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="code-badge">APT-001</span></td>
                    <td class="font-bold">Pengembangan Aplikasi Layanan Publik Terpadu</td>
                    <td class="text-sub">Bidang Aplikasi dan Informatika</td>
                    <td class="text-sub">2 indikator</td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill" style="width: 45%;"></div></div>
                            <span class="pg-text">45,00%</span>
                        </div>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill bg-cyan" style="width: 50%;"></div></div>
                            <span class="pg-text">50,00%</span>
                        </div>
                    </td>
                    <td><span class="badge-status st-kurang">Kurang</span></td>
                </tr>
                <tr>
                    <td><span class="code-badge">APT-002</span></td>
                    <td class="font-bold">Penyusunan Satu Data Kota Tomohon</td>
                    <td class="text-sub">Bidang Aplikasi dan Informatika</td>
                    <td class="text-sub">1 indikator</td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill" style="width: 50%;"></div></div>
                            <span class="pg-text">50,00%</span>
                        </div>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill bg-cyan" style="width: 37.5%;"></div></div>
                            <span class="pg-text">37,50%</span>
                        </div>
                    </td>
                    <td><span class="badge-status st-cukup">Cukup</span></td>
                </tr>
                <tr>
                    <td><span class="code-badge">IKP-001</span></td>
                    <td class="font-bold">Diseminasi Informasi Publik Melalui Media Sosial</td>
                    <td class="text-sub">Bidang Informasi dan Komunikasi Publik</td>
                    <td class="text-sub">2 indikator</td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill" style="width: 74.75%;"></div></div>
                            <span class="pg-text">74,75%</span>
                        </div>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill bg-cyan" style="width: 60%;"></div></div>
                            <span class="pg-text">60,00%</span>
                        </div>
                    </td>
                    <td><span class="badge-status st-baik">Baik</span></td>
                </tr>
                <tr>
                    <td><span class="code-badge">IKP-002</span></td>
                    <td class="font-bold">Pembinaan Kelompok Informasi Masyarakat (KIM)</td>
                    <td class="text-sub">Bidang Informasi dan Komunikasi Publik</td>
                    <td class="text-sub">1 indikator</td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill" style="width: 100%;"></div></div>
                            <span class="pg-text">100,00%</span>
                        </div>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar"><div class="pg-fill bg-cyan" style="width: 97.5%;"></div></div>
                            <span class="pg-text">97,50%</span>
                        </div>
                    </td>
                    <td><span class="badge-status st-sangat-baik">Sangat Baik</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Kartu Sekunder: Capaian per Bidang (Animasi Floating/Mengambang saat di-scroll) -->
<div class="content-card" data-aos="fade-up" data-aos-delay="300">
    <div class="card-title-bar" style="margin-bottom: 20px;">
        <div class="card-title-left">
            <i class="bi bi-graph-up-arrow" style="color: #2563EB; font-size: 22px;"></i>
            <h3 style="font-size: 19px;">Capaian per Bidang</h3>
        </div>
    </div>

    <div class="bidang-grid">
        <div class="bidang-item-card" data-aos="zoom-in" data-aos-delay="100">
            <div class="bidang-item-icon bg-light-green">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="bidang-item-details">
                <h4>Sekretariat</h4>
                <p>1 kegiatan</p>
                <div class="bidang-capaian">Capaian target 20,00%</div>
                <div class="pg-bar" style="margin-top: 8px;"><div class="pg-fill bg-green" style="width: 20%;"></div></div>
                <a href="{{ route('kegiatan.index') }}" class="bidang-link">Selengkapnya →</a>
            </div>
        </div>

        <div class="bidang-item-card" data-aos="zoom-in" data-aos-delay="200">
            <div class="bidang-item-icon bg-light-cyan">
                <i class="bi bi-broadcast"></i>
            </div>
            <div class="bidang-item-details">
                <h4>Bidang Informasi dan Komunikasi Publik</h4>
                <p>2 kegiatan</p>
                <div class="bidang-capaian">Capaian target 87,38%</div>
                <div class="pg-bar" style="margin-top: 8px;"><div class="pg-fill bg-cyan" style="width: 87.38%;"></div></div>
                <a href="{{ route('kegiatan.index') }}" class="bidang-link">Selengkapnya →</a>
            </div>
        </div>

        <div class="bidang-item-card" data-aos="zoom-in" data-aos-delay="300">
            <div class="bidang-item-icon bg-light-purple">
                <i class="bi bi-code-slash"></i>
            </div>
            <div class="bidang-item-details">
                <h4>Bidang Aplikasi dan Informatika</h4>
                <p>2 kegiatan</p>
                <div class="bidang-capaian">Capaian target 47,50%</div>
                <div class="pg-bar" style="margin-top: 8px;"><div class="pg-fill" style="width: 47.5%;"></div></div>
                <a href="{{ route('kegiatan.index') }}" class="bidang-link">Selengkapnya →</a>
            </div>
        </div>

        <div class="bidang-item-card" data-aos="zoom-in" data-aos-delay="400">
            <div class="bidang-item-icon bg-light-violet">
                <i class="bi bi-building"></i>
            </div>
            <div class="bidang-item-details">
                <h4>Bidang Infrastruktur TIK dan Persandian</h4>
                <p>2 kegiatan</p>
                <div class="bidang-capaian">Capaian target 40,87%</div>
                <div class="pg-bar" style="margin-top: 8px;"><div class="pg-fill bg-violet" style="width: 40.87%;"></div></div>
                <a href="{{ route('kegiatan.index') }}" class="bidang-link">Selengkapnya →</a>
            </div>
        </div>
    </div>
</div>
@endsection