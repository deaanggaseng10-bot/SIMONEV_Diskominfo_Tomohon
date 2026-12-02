@extends('layouts.app')

@section('title', 'Tambah Kegiatan - SIMONEV Kota Tomohon')

@section('content')
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Tambah Kegiatan & Kinerja Pegawai</h5>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kegiatan.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Kegiatan</label>
                        <input type="text" name="kode" value="{{ old('kode') }}" class="form-control" placeholder="Contoh: 2.16.01.2.01.0001">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Nama Kegiatan</label>
                        <input type="text" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bidang</label>
                        <input type="text" name="bidang" value="{{ old('bidang', 'Sekretariat') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kinerja Pegawai Diskominfo</label>
                        <input type="text" name="kinerja_pegawai" value="{{ old('kinerja_pegawai') }}" class="form-control" placeholder="Contoh: Penyusunan Laporan Kinerja Tepat Waktu" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nilai Capaian (0–100)</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_capaian" value="{{ old('nilai_capaian', 85) }}" class="form-control" required>
                        <div class="form-text">Predikat: 92–100 = A | 75–91 = Baik | 50–74 = Cukup</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Berjalan" {{ old('status') === 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="Selesai" {{ old('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection