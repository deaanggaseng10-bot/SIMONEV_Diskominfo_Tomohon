@extends('layouts.app')

@section('title', 'Dashboard - SIMONEV Kota Tomohon')

@section('content')
@php
    $predikatSkala = function ($nilai): array {
        $n = (float) ($nilai ?? 85);
        if ($n >= 92) {
            return ['label' => 'A (Sangat Baik)', 'badge' => 'bg-success text-white'];
        }
        if ($n >= 75) {
            return ['label' => 'Baik', 'badge' => 'bg-primary text-white'];
        }
        if ($n >= 50) {
            return ['label' => 'Cukup', 'badge' => 'bg-warning text-dark'];
        }
        return ['label' => 'Kurang', 'badge' => 'bg-danger text-white'];
    };

    $listKegiatan = collect($kegiatanTerbaru ?? $kegiatans ?? []);
    if ($listKegiatan->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('kegiatans')) {
        $listKegiatan = collect(\Illuminate\Support\Facades\DB::table('kegiatans')->orderBy('id')->take(10)->get());
    }

    $totalKegiatanCount = $totalKegiatan ?? $listKegiatan->count();
    $rataCapaian = $rataRataCapaian ?? ($listKegiatan->count() > 0 ? round($listKegiatan->avg(fn ($r) => (float) ($r->nilai_capaian ?? 85)), 2) : 85);
    $rataPredikat = $predikatSkala($rataCapaian);
@endphp

<style>
    .dash-hero {
        border-radius: 12px;
        overflow: hidden;
        min-height: 108px;
        background:
            linear-gradient(90deg, rgba(15, 36, 71, 0.88) 0%, rgba(23, 58, 112, 0.74) 55%, rgba(15, 36, 71, 0.85) 100%),
            url('{{ asset("images/hero_tomohon.jpg") }}') center center / cover no-repeat;
        box-shadow: 0 4px 14px rgba(15, 35, 70, 0.08);
    }
    .dash-stat-card {
        border: 0;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(15, 35, 70, 0.05);
    }
    .dash-table {
        font-size: 0.8125rem;
    }
    .dash-table thead th {
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        padding-top: 0.6rem;
        padding-bottom: 0.6rem;
        white-space: nowrap;
    }
    .dash-table tbody td {
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        vertical-align: middle;
    }
    .dash-table .badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.24rem 0.5rem;
    }
</style>

<div class="container-fluid py-2">
    <div class="dash-hero px-4 py-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo_tomohon.png') }}" alt="Logo Tomohon" style="height: 46px; width: auto;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    PEMERINTAH KOTA TOMOHON
                </div>
                <h5 class="fw-bold mb-1 text-white">SIMONEV KOTA TOMOHON</h5>
                <div style="font-size: 0.82rem; color: #e2e8f0;">
                    Monitoring dan Evaluasi Kinerja Pegawai serta Pelaksanaan Kegiatan pada Dinas Komunikasi dan Informatika Kota Tomohon.
                </div>
            </div>
        </div>
        <div class="text-end d-none d-md-block">
            <div style="font-size: 0.72rem; color: #cbd5e1;">Bersama</div>
            <div class="fw-bold text-warning" style="font-size: 0.9rem;">Menuju Tomohon Digital</div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card dash-stat-card h-100">
                <div class="card-body py-3">
                    <div class="text-muted small fw-semibold">Total Kegiatan</div>
                    <div class="fs-4 fw-bold text-dark mt-1">{{ $totalKegiatanCount }}</div>
                    <div class="text-muted" style="font-size: 0.74rem;">Periode kinerja berjalan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dash-stat-card h-100">
                <div class="card-body py-3">
                    <div class="text-muted small fw-semibold">Rata-rata Nilai Capaian</div>
                    <div class="fs-4 fw-bold text-primary mt-1">{{ rtrim(rtrim(number_format((float) $rataCapaian, 2, ',', '.'), '0'), ',') }}</div>
                    <span class="badge {{ $rataPredikat['badge'] }}">{{ $rataPredikat['label'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card dash-stat-card h-100">
                <div class="card-body py-3">
                    <div class="text-muted small fw-semibold">Skala Predikat Nilai</div>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <span class="badge bg-success">92–100: A (Sangat Baik)</span>
                        <span class="badge bg-primary">75–91: Baik</span>
                        <span class="badge bg-warning text-dark">50–74: Cukup</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Daftar Kegiatan & Capaian Kinerja</h6>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua &rarr;</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 dash-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 55px;">NO</th>
                            <th style="width: 145px;">KODE</th>
                            <th>NAMA KEGIATAN</th>
                            <th>BIDANG</th>
                            <th>KINERJA PEGAWAI</th>
                            <th>NILAI CAPAIAN</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($listKegiatan->take(10) as $idx => $item)
                            @php
                                $nilai = isset($item->nilai_capaian) && $item->nilai_capaian !== null ? (float) $item->nilai_capaian : 85.0;
                                $pred = $predikatSkala($nilai);
                                $status = $item->status ?? 'Berjalan';
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $item->kode ?? $item->kode_kegiatan ?? '-' }}</span></td>
                                <td class="fw-semibold">{{ $item->nama_kegiatan ?? $item->nama ?? '-' }}</td>
                                <td>{{ $item->bidang ?? '-' }}</td>
                                <td>{{ $item->kinerja_pegawai ?? 'Kinerja Pegawai Diskominfo - Pelaksanaan Tugas' }}</td>
                                <td>
                                    <span class="fw-bold me-1">{{ rtrim(rtrim(number_format($nilai, 2, ',', '.'), '0'), ',') }}</span>
                                    <span class="badge {{ $pred['badge'] }}">{{ $pred['label'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ strtolower($status) === 'selesai' ? 'bg-success' : 'bg-info text-dark' }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection