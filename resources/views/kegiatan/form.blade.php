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
            <h3 class="fw-bold mb-1 text-white" style="font-size: 1.75rem;">{{ isset($kegiatan->id) ? 'Edit Kegiatan' : 'Tambah Kegiatan Baru' }}</h3>
            <p class="mb-0 text-white-50 small">Formulir pengelolaan data kegiatan.</p>
        </div>
        <div>
            <a href="{{ route('kegiatan.index') }}" class="btn btn-light fw-bold px-3 py-2 shadow-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

<div class="container-fluid px-4 pb-4">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <form action="{{ isset($kegiatan->id) ? route('kegiatan.update', $kegiatan->id) : route('kegiatan.store') }}" method="POST">
            @csrf
            @if(isset($kegiatan->id))
                @method('PUT')
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Bidang *</label>
                    <select name="bidang_id" class="form-select shadow-none @error('bidang_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Bidang --</option>
                        <option value="1" {{ (old('bidang_id', $kegiatan->bidang_id ?? '') == 1) ? 'selected' : '' }}>Aplikasi Informatika dan Persandian</option>
                        <option value="2" {{ (old('bidang_id', $kegiatan->bidang_id ?? '') == 2) ? 'selected' : '' }}>Infrastruktur TIK</option>
                        <option value="3" {{ (old('bidang_id', $kegiatan->bidang_id ?? '') == 3) ? 'selected' : '' }}>Informasi dan Komunikasi Publik</option>
                        <option value="4" {{ (old('bidang_id', $kegiatan->bidang_id ?? '') == 4) ? 'selected' : '' }}>Sekretariat</option>
                    </select>
                    @error('bidang_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Kode Kegiatan *</label>
                    <input type="text" name="kode" value="{{ old('kode', $kegiatan->kode ?? '') }}" class="form-control shadow-none @error('kode') is-invalid @enderror" placeholder="Contoh: APT-01" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Nama Kegiatan *</label>
                <input type="text" name="nama" value="{{ old('nama', $kegiatan->nama ?? '') }}" class="form-control shadow-none @error('nama') is-invalid @enderror" placeholder="Masukkan nama kegiatan..." required>
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Deskripsi</label>
                <textarea name="deskripsi" class="form-control shadow-none @error('deskripsi') is-invalid @enderror" rows="3" placeholder="Deskripsi kegiatan...">{{ old('deskripsi', $kegiatan->deskripsi ?? '') }}</textarea>
                @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Tanggal Mulai *</label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai ?? '') }}" class="form-control shadow-none @error('tanggal_mulai') is-invalid @enderror" required>
                    @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Tanggal Selesai *</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai ?? '') }}" class="form-control shadow-none @error('tanggal_selesai') is-invalid @enderror" required>
                    @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Kinerja Pegawai (Rp) *</label>
                    <input type="number" step="any" name="anggaran" value="{{ old('anggaran', $kegiatan->anggaran ?? '') }}" class="form-control shadow-none @error('anggaran') is-invalid @enderror" placeholder="Contoh: 50000000" required>
                    @error('anggaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Sumber Dana</label>
                    <input type="text" name="sumber_dana" value="{{ old('sumber_dana', $kegiatan->sumber_dana ?? '') }}" class="form-control shadow-none @error('sumber_dana') is-invalid @enderror" placeholder="Contoh: APBD Tomohon">
                    @error('sumber_dana')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi ?? '') }}" class="form-control shadow-none @error('lokasi') is-invalid @enderror" placeholder="Lokasi kegiatan...">
                    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-dark">Penanggung Jawab</label>
                    <input type="text" name="penanggung_jawab" value="{{ old('penanggung_jawab', $kegiatan->penanggung_jawab ?? '') }}" class="form-control shadow-none @error('penanggung_jawab') is-invalid @enderror" placeholder="Nama penanggung jawab...">
                    @error('penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold text-dark">Status Kegiatan *</label>
                <select name="status" class="form-select shadow-none @error('status') is-invalid @enderror" required>
                    <option value="belum_mulai" {{ old('status', $kegiatan->status ?? '') == 'belum_mulai' ? 'selected' : '' }}>Belum Mulai</option>
                    <option value="berjalan" {{ old('status', $kegiatan->status ?? '') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="selesai" {{ old('status', $kegiatan->status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn text-white fw-bold px-4 py-2 shadow-sm" style="background: #059669; border-radius: 8px;">
                    <i class="bi bi-save"></i> Simpan Kegiatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection