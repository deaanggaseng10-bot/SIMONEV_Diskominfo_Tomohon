@extends('layouts.app')

@section('content')
@php
    $rec = $dokumentasi ?? ($item ?? (object) []);
    $fotoRaw = $rec->foto ?? null;
    $fotoUrl = null;
    if (is_string($fotoRaw) && trim($fotoRaw) !== '') {
        $clean = ltrim(trim($fotoRaw), '/');
        if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
            $fotoUrl = $clean;
        } elseif (file_exists(public_path($clean))) {
            $fotoUrl = asset($clean);
        } elseif (file_exists(public_path('storage/' . $clean))) {
            $fotoUrl = asset('storage/' . $clean);
        } elseif (file_exists(public_path('storage/dokumentasi/' . $clean))) {
            $fotoUrl = asset('storage/dokumentasi/' . $clean);
        }
    }
    $recId = $rec->id ?? (request()->route('id') ?? last(request()->segments()));
@endphp

<div class="container-fluid py-2">
    <div class="banner-mountain-bg rounded-3 px-4 py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="height: 48px; width: auto; background: #fff; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    DETAIL DOKUMENTASI
                </div>
                <h4 class="fw-bold mb-1 text-white">Detail Dokumentasi Kegiatan</h4>
                <div style="font-size: 0.84rem; color: #e2e8f0;">
                    Rincian foto dan keterangan bukti pelaksanaan kegiatan Diskominfo Kota Tomohon.
                </div>
            </div>
        </div>
        <div>
            <a href="{{ route('dokumentasi.index') }}" class="btn btn-light btn-sm fw-semibold text-primary px-3">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <span class="badge bg-primary mb-2">{{ $rec->kode ?? '-' }}</span>
            <h4 class="fw-bold text-dark mb-1">{{ $rec->nama_kegiatan ?? '-' }}</h4>
            <div class="text-muted small mb-4">
                <i class="bi bi-building me-1"></i> {{ $rec->bidang ?? 'Sekretariat' }}
            </div>

            <div class="mb-4">
                <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                    FOTO DOKUMENTASI
                </div>
                @if($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="Foto Dokumentasi" class="img-fluid rounded-3 border" style="max-height: 360px; object-fit: cover;">
                @else
                    <div class="p-4 bg-light border rounded-3 text-center text-muted">
                        <i class="bi bi-image fs-2 d-block mb-2"></i>
                        Belum ada file foto dokumentasi terunggah untuk kegiatan ini.
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <div class="text-uppercase text-muted fw-semibold mb-2" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                    KETERANGAN / BUKTI
                </div>
                <div class="p-3 bg-light border rounded-3 text-secondary">
                    {{ $rec->keterangan ?? '-' }}
                </div>
            </div>

            <div class="d-flex gap-2">
                @if(\Illuminate\Support\Facades\Route::has('dokumentasi.edit'))
                    <a href="{{ route('dokumentasi.edit', $recId) }}" class="btn btn-warning fw-semibold text-dark px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit Dokumentasi
                    </a>
                @endif
                <a href="{{ route('dokumentasi.index') }}" class="btn btn-secondary px-3">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection