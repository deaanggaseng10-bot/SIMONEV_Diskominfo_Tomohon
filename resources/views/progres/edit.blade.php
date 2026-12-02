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
    $__allowWrite = in_array($__uRole, ['administrator', 'operator'], true);
@endphp
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 16px; border: 1px solid #CBD5E1 !important;">
                <div class="card-header bg-white py-3" style="border-top-left-radius: 16px; border-top-right-radius: 16px; border-bottom: 1px solid #CBD5E1;">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-pencil-square me-2"></i> Edit Data Progres Kegiatan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('progres.update', $progres->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kegiatan_id" class="form-label fw-bold small">Pilih Kegiatan</label>
                            <select name="kegiatan_id" id="kegiatan_id" class="form-select @error('kegiatan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kegiatan --</option>
                                @foreach($kegiatans as $k)
                                    <option value="{{ $k->id }}" {{ (old('kegiatan_id', $progres->kegiatan_id) == $k->id) ? 'selected' : '' }}>
                                        {{ $k->kode ?? $k->kode_kegiatan ?? '-' }} - {{ $k->nama ?? $k->nama_kegiatan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kegiatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal" class="form-label fw-bold small">Tanggal Pelaporan</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $progres->tanggal) }}" required>
                            @error('tanggal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nilai_progres" class="form-label fw-bold small">Nilai Progres (%)</label>
                            <input type="number" step="0.01" name="nilai_progres" id="nilai_progres" class="form-control @error('nilai_progres') is-invalid @enderror" value="{{ old('nilai_progres', $progres->nilai_progres ?? $progres->persentase) }}" placeholder="Contoh: 75.5" required>
                            @error('nilai_progres')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="catatan" class="form-label fw-bold small">Catatan / Kendala</label>
                            <textarea name="catatan" id="catatan" rows="4" class="form-control @error('catatan') is-invalid @enderror" placeholder="Tuliskan catatan progres atau kendala di lapangan...">{{ old('catatan', $progres->catatan ?? $progres->keterangan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('progres.index') }}" class="btn btn-secondary px-4 fw-bold shadow-sm">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection