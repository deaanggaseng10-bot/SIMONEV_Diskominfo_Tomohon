@extends('layouts.app')

@section('content')
@php
    $rec = $dokumentasi ?? ($item ?? (object) []);
    $recId = $rec->id ?? (request()->route('id') ?? last(request()->segments()));
@endphp

<div class="container-fluid py-2">
    <div class="banner-mountain-bg rounded-3 px-4 py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="height: 48px; width: auto; background: #fff; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    EDIT DOKUMENTASI
                </div>
                <h4 class="fw-bold mb-1 text-white">Edit Dokumentasi Kegiatan</h4>
                <div style="font-size: 0.84rem; color: #e2e8f0;">
                    Perbarui foto dan keterangan dokumentasi kegiatan Diskominfo Kota Tomohon.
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
            <form action="{{ route('dokumentasi.update', $recId) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan', $rec->nama_kegiatan ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bidang</label>
                    <input type="text" name="bidang" class="form-control" value="{{ old('bidang', $rec->bidang ?? '') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Upload Foto Dokumentasi (JPG/PNG/WEBP)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan / Bukti</label>
                    <textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $rec->keterangan ?? '') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dokumentasi.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection