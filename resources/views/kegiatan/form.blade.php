@extends('layouts.app')
@php $edit = $kegiatan->exists; @endphp
@section('title', $edit ? 'Ubah Kegiatan' : 'Tambah Kegiatan')
@section('heading', $edit ? 'Ubah Kegiatan' : 'Tambah Kegiatan')

@section('content')
<div class="page-title">
    <div><h3>{{ $edit ? 'Ubah Kegiatan' : 'Tambah Kegiatan' }}</h3><p>Isi data induk kegiatan. Target, progres, realisasi, dan dokumentasi diisi setelah kegiatan tersimpan.</p></div>
    <a href="{{ $edit ? route('kegiatan.show', $kegiatan) : route('kegiatan.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

<form method="POST" action="{{ $edit ? route('kegiatan.update', $kegiatan) : route('kegiatan.store') }}" class="card-x">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="card-body-x">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Kegiatan *</label>
                <input name="kode" value="{{ old('kode', $kegiatan->kode) }}" class="form-control @error('kode') is-invalid @enderror" required maxlength="30" placeholder="mis. IKP-003">
                <x-error name="kode" />
            </div>
            <div class="col-md-9">
                <label class="form-label">Nama Kegiatan *</label>
                <input name="nama" value="{{ old('nama', $kegiatan->nama) }}" class="form-control @error('nama') is-invalid @enderror" required maxlength="255">
                <x-error name="nama" />
            </div>
            <div class="col-md-6">
                <label class="form-label">Bidang Pelaksana *</label>
                <select name="bidang_id" class="form-select @error('bidang_id') is-invalid @enderror" required>
                    @if ($bidang->count() > 1)<option value="">— Pilih bidang —</option>@endif
                    @foreach ($bidang as $b)<option value="{{ $b->id }}" @selected(old('bidang_id', $kegiatan->bidang_id) == $b->id)>{{ $b->nama }}</option>@endforeach
                </select>
                <x-error name="bidang_id" />
            </div>
            <div class="col-md-6">
                <label class="form-label">Penanggung Jawab</label>
                <input name="penanggung_jawab" value="{{ old('penanggung_jawab', $kegiatan->penanggung_jawab) }}" class="form-control" maxlength="150">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai *</label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', optional($kegiatan->tanggal_mulai)->format('Y-m-d')) }}" class="form-control @error('tanggal_mulai') is-invalid @enderror" required>
                <x-error name="tanggal_mulai" />
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Selesai *</label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', optional($kegiatan->tanggal_selesai)->format('Y-m-d')) }}" class="form-control @error('tanggal_selesai') is-invalid @enderror" required>
                <x-error name="tanggal_selesai" />
            </div>
            <div class="col-md-3">
                <label class="form-label">Pagu Anggaran (Rp) *</label>
                <input type="number" step="0.01" min="0" name="anggaran" value="{{ old('anggaran', $kegiatan->anggaran ?? 0) }}" class="form-control @error('anggaran') is-invalid @enderror" required>
                <x-error name="anggaran" />
            </div>
            <div class="col-md-3">
                <label class="form-label">Sumber Dana</label>
                <input name="sumber_dana" value="{{ old('sumber_dana', $kegiatan->sumber_dana) }}" class="form-control" maxlength="100" placeholder="APBD / DAK / lainnya">
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi</label>
                <input name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi) }}" class="form-control" maxlength="255">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach (\App\Models\Kegiatan::STATUS as $k => $s)<option value="{{ $k }}" @selected(old('status', $kegiatan->status) === $k)>{{ $s[0] }}</option>@endforeach
                </select>
                <div class="form-text">Status akan otomatis menyesuaikan saat progres dicatat (100% = Selesai).</div>
                <x-error name="status" />
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control" maxlength="3000">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
            </div>
        </div>
    </div>
    <div class="p-3 border-top d-flex justify-content-end gap-2">
        <a href="{{ $edit ? route('kegiatan.show', $kegiatan) : route('kegiatan.index') }}" class="btn btn-light">Batal</a>
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Kegiatan</button>
    </div>
</form>
@endsection
