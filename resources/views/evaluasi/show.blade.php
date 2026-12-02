<style>
    .simonev-banner {
        border-radius: 12px;
        min-height: 98px;
        background: linear-gradient(90deg, #0f2447 0%, #173a70 55%, #1d4ed8 100%);
        box-shadow: 0 4px 14px rgba(15, 35, 70, 0.08);
    }
    .simonev-table {
        font-size: 0.8125rem;
    }
    .simonev-table thead th {
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
        white-space: nowrap;
    }
    .simonev-table tbody td {
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
        vertical-align: middle;
    }
    .simonev-table .badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
    }
</style>
@php
    $__rawURole = strtolower(trim((string) (auth()->user()->role ?? '')));
    $__uRole = match ($__rawURole) {
        'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
        'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
        'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
        default => str_replace(' ', '_', $__rawURole),
    };
    $__allowWrite = in_array($__uRole, ['administrator', 'pimpinan'], true);
@endphp
@extends('layouts.app')
@section('title', $kegiatan->nama)
@section('heading', 'Detail Evaluasi Kegiatan')

@section('content')
@php 
    $u = auth()->user(); 
    $capaian = $kegiatan->capaian ?? 0; 
    [$kat, $katWarna] = function_exists('kategori_capaian') ? kategori_capaian($capaian) : ['Cukup', 'warning']; 
@endphp

<!-- Judul Halaman & Tombol Aksi -->
<div class="page-title d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{ $kegiatan->nama }}</h3>
        <p class="mb-0 text-muted small">
            <span class="badge-soft badge-soft-primary">{{ $kegiatan->kode }}</span> 
            {{ $kegiatan->bidang?->nama ?? 'Tanpa Bidang' }} &bull; 
            <span class="ms-1"><x-status :kegiatan="$kegiatan" /></span>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ url('kegiatan/' . $kegiatan->id) }}" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kegiatan
        </a>
    </div>
</div>

<!-- 3 Kotak Statistik Atas -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card p-3 border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="stat-icon ic-cyan mb-2"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value fw-bold fs-3">{{ $kegiatan->persen_progres }}%</div>
            <div class="stat-label text-muted small">Progres Terakhir</div>
            <div class="stat-note small text-muted">Waktu berjalan {{ $kegiatan->persen_waktu }}%</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-3 border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="stat-icon ic-green mb-2"><i class="bi bi-bullseye"></i></div>
            <div class="stat-value fw-bold fs-3">{{ function_exists('angka') ? angka($capaian, 1) : $capaian }}%</div>
            <div class="stat-label text-muted small">Capaian Target</div>
            <div class="stat-note mt-1"><span class="badge-soft badge-soft-{{ $katWarna }}">{{ $kat }}</span></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-3 border-0 shadow-sm rounded-4 bg-white h-100">
            <div class="stat-icon ic-amber mb-2"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-value fw-bold fs-4">{{ function_exists('rupiah') ? rupiah($kegiatan->serapan) : $kegiatan->serapan }}</div>
            <div class="stat-label text-muted small">Realisasi Kinerja Pegawai</div>
            <div class="stat-note small text-muted">Pagu {{ function_exists('rupiah') ? rupiah($kegiatan->kinerja pegawai) : $kegiatan->kinerja pegawai }}</div>
        </div>
    </div>
</div>

<!-- Konten Utama Evaluasi -->
<div class="row g-4">
    <!-- Kolom Kiri: Form & Daftar Evaluasi -->
    <div class="col-lg-8">
        <!-- Form Tambah Catatan Evaluasi (Khusus Admin / Pimpinan) -->
        @if ($u->isAdmin() || $u->isPimpinan())
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom fw-bold">
                <i class="bi bi-clipboard-plus text-primary me-2"></i> Tambah Catatan Evaluasi
            </div>
            <div class="card-body p-4">
                <form action="{{ url('evaluasi/' . $kegiatan->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Periode Evaluasi</label>
                        <input type="text" name="periode" class="form-control @error('periode') is-invalid @enderror" value="{{ old('periode') }}" placeholder="Contoh: Triwulan I 2026" required>
                        @error('periode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kendala / Hambatan (Opsional)</label>
                        <textarea name="kendala" rows="3" class="form-control @error('kendala') is-invalid @enderror" placeholder="Sebutkan kendala jika ada...">{{ old('kendala') }}</textarea>
                        @error('kendala')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Rekomendasi</label>
                        <textarea name="rekomendasi" rows="3" class="form-control @error('rekomendasi') is-invalid @enderror" placeholder="Berikan rekomendasi perbaikan..." required>{{ old('rekomendasi') }}</textarea>
                        @error('rekomendasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tindak Lanjut (Opsional)</label>
                        <textarea name="tindak_lanjut" rows="2" class="form-control @error('tindak_lanjut') is-invalid @enderror" placeholder="Rencana tindak lanjut...">{{ old('tindak_lanjut') }}</textarea>
                        @error('tindak_lanjut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Simpan Evaluasi
                    </button>
                </form>
            </div>
        </div>
        @endif

        <!-- Daftar Riwayat Catatan Evaluasi -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom fw-bold">
                <i class="bi bi-clock-history text-primary me-2"></i> Riwayat Catatan Evaluasi
            </div>
            <div class="card-body p-4">
                @forelse ($kegiatan->evaluasi as $eval)
                    <div class="p-3 mb-3 border rounded-3 bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="fw-bold text-dark">{{ $eval->periode }}</span>
                                <span class="text-muted small ms-2">Oleh: {{ $eval->evaluator->name ?? 'Administrator' }}</span>
                            </div>
                            <span class="badge bg-secondary">{{ $eval->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="small mb-2">
                            <strong>Kendala:</strong> {{ $eval->kendala ?: '—' }}
                        </div>
                        <div class="small mb-2">
                            <strong>Rekomendasi:</strong> {{ $eval->rekomendasi }}
                        </div>
                        <div class="small text-muted">
                            <strong>Tindak Lanjut:</strong> {{ $eval->tindak_lanjut ?: '—' }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        <i class="bi bi-journal-x fs-3 d-block mb-2"></i> Belum ada catatan evaluasi untuk kegiatan ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Informasi -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white py-3 px-4 border-bottom fw-bold">
                <i class="bi bi-info-circle text-primary me-2"></i> Informasi Kegiatan
            </div>
            <div class="card-body p-4">
                <p class="small text-muted mb-2"><strong>Penanggung Jawab:</strong> {{ $kegiatan->penanggung_jawab ?? '-' }}</p>
                <p class="small text-muted mb-2"><strong>Lokasi:</strong> {{ $kegiatan->lokasi ?? '-' }}</p>
                <p class="small text-muted mb-0"><strong>Sumber Dana:</strong> {{ $kegiatan->sumber_dana ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection