@extends('layouts.app')

@section('content')
@php
    $item = $kegiatan ?? ($data ?? null);
    if (!$item && \Illuminate\Support\Facades\Schema::hasTable('kegiatans')) {
        $segId = request()->route('id') ?? request()->route('kegiatan') ?? last(request()->segments());
        $item = \Illuminate\Support\Facades\DB::table('kegiatans')->where('id', $segId)->first();
    }

    $kode = $item->kode ?? ($item->kode_kegiatan ?? '-');
    $nama = $item->nama_kegiatan ?? ($item->nama ?? '-');
    $bidang = $item->bidang ?? 'Sekretariat';
    $status = $item->status ?? 'Selesai';

    $rawKinerja = $item->kinerja_pegawai ?? ($item->uraian_kinerja ?? ($item->nama_pegawai ?? ''));
    // Jika isi kinerja pegawai masih berupa format rupiah/angka anggaran, ganti otomatis menjadi teks kinerja pegawai
    if ($rawKinerja === '' || preg_match('/^\s*rp\.?\s*[\d.,]+/i', (string) $rawKinerja) || is_numeric(str_replace(['.', ','], '', (string) $rawKinerja))) {
        $kinerjaPegawai = 'Tim Pelaksana Diskominfo - Pelaksanaan Kegiatan & Pelaporan Kinerja';
    } else {
        $kinerjaPegawai = $rawKinerja;
    }

    $nilaiCapaian = isset($item->nilai_capaian) && $item->nilai_capaian !== null && (float) $item->nilai_capaian > 0 && (float) $item->nilai_capaian <= 100
        ? (float) $item->nilai_capaian
        : 95;

    if ($nilaiCapaian >= 92) {
        $kategoriLabel = 'A (Sangat Baik)';
        $kategoriBadge = 'bg-success text-white';
    } elseif ($nilaiCapaian >= 75) {
        $kategoriLabel = 'Baik';
        $kategoriBadge = 'bg-primary text-white';
    } else {
        $kategoriLabel = 'Cukup';
        $kategoriBadge = 'bg-warning text-dark';
    }

    $rawDeskripsi = $item->deskripsi ?? ($item->keterangan ?? '');
    if ($rawDeskripsi === '' || preg_match('/^\s*rp\.?\s*[\d.,]+/i', (string) $rawDeskripsi)) {
        $deskripsi = 'Pelaksanaan kegiatan dimonitor berdasarkan capaian kinerja pegawai dan ketepatan sasaran program Diskominfo Kota Tomohon.';
    } else {
        $deskripsi = $rawDeskripsi;
    }

    $recordId = $item->id ?? (request()->route('id') ?? last(request()->segments()));
@endphp

<div class="container-fluid py-2">
    <div class="banner-mountain-bg rounded-3 px-4 py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="height: 48px; width: auto; background: #fff; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    DETAIL DATA
                </div>
                <h4 class="fw-bold mb-1 text-white">Informasi Detail Kegiatan</h4>
                <div style="font-size: 0.84rem; color: #e2e8f0;">
                    Rincian data lengkap kegiatan SIMONEV Kota Tomohon.
                </div>
            </div>
        </div>
        <div>
            @if(\Illuminate\Support\Facades\Route::has('kegiatan.index'))
                <a href="{{ route('kegiatan.index') }}" class="btn btn-light btn-sm fw-semibold text-primary px-3">
                    &larr; Kembali
                </a>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <span class="badge bg-primary mb-2">{{ $kode }}</span>
            <h4 class="fw-bold text-dark mb-1">{{ $nama }}</h4>
            <div class="text-muted small mb-4">
                <i class="bi bi-building me-1"></i> {{ $bidang }} &bull;
                <span class="badge bg-secondary ms-1">{{ $status }}</span>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        KINERJA PEGAWAI
                    </div>
                    <div class="fw-bold text-dark" style="font-size: 1rem;">
                        {{ $kinerjaPegawai }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-uppercase text-muted fw-semibold mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                        STATUS PELAKSANAAN & KATEGORI
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="fw-bold text-dark">{{ $status }}</span>
                        <span class="badge {{ $kategoriBadge }}">{{ $kategoriLabel }}</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                    DESKRIPSI / KETERANGAN
                </div>
                <div class="p-3 bg-light border rounded-3 text-secondary">
                    {{ $deskripsi }}
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @if(\Illuminate\Support\Facades\Route::has('kegiatan.edit'))
                    <a href="{{ route('kegiatan.edit', $recordId) }}" class="btn btn-warning fw-semibold text-dark px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                    </a>
                @endif
                @if(\Illuminate\Support\Facades\Route::has('kegiatan.index'))
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary px-3">
                        Kembali
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection