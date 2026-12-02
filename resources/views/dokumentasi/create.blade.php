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
<div class="container-fluid px-4 pt-3">
    <div class="shadow-sm mb-4 text-white rounded-4 d-flex justify-content-between align-items-center flex-wrap" 
         style="background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 50%, #1e40af 100%); padding: 2rem 2.5rem; border: 1px solid rgba(255,255,255,0.1);">
        <div>
            <div class="small text-white-50 text-uppercase fw-semibold mb-1" style="letter-spacing: 1px;">SIMONEV / KELOLA DATA</div>
            <h3 class="fw-bold mb-1 text-white" style="font-size: 1.75rem;">Tambah Dokumentasi</h3>
            <p class="mb-0 text-white-50 small">Unggah arsip foto atau dokumen bukti fisik kegiatan.</p>
        </div>
        <div>
            <a href="{{ route('dokumentasi.index') }}" class="btn btn-light fw-bold px-3 py-2 shadow-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

<div class="container-fluid px-4 pb-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <form action="{{ route('dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Pilih Kegiatan</label>
                <select name="kegiatan_id" class="form-select shadow-none @error('kegiatan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kegiatan Terkait --</option>
                    @foreach($kegiatans as $k)
                        <option value="{{ $k->id }}" {{ old('kegiatan_id') == $k->id ? 'selected' : '' }}>{{ $k->kode }} - {{ $k->nama }}</option>
                    @endforeach
                </select>
                @error('kegiatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Judul / Keterangan File</label>
                <input type="text" name="judul" value="{{ old('judul') }}" class="form-control shadow-none @error('judul') is-invalid @enderror" placeholder="Contoh: Foto Kegiatan Pemasangan Wifi" required>
                @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">File Dokumentasi (Foto/PDF/Doc)</label>
                <input type="file" name="file" class="form-control shadow-none @error('file') is-invalid @enderror" required>
                <div class="form-text">Format yang diizinkan: JPG, JPEG, PNG, PDF, DOCX (Maks. 5MB).</div>
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn text-white fw-bold px-4 py-2 shadow-sm" style="background: #059669; border-radius: 8px;">
                    <i class="bi bi-upload"></i> Unggah Dokumentasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection