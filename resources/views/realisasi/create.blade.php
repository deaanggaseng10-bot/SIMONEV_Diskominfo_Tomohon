@extends('layouts.app')

@section('content')
@php
    $kegiatansList = collect($kegiatans ?? []);
    if ($kegiatansList->isEmpty() && \Illuminate\Support\Facades\Schema::hasTable('kegiatans')) {
        $kegiatansList = collect(\Illuminate\Support\Facades\DB::table('kegiatans')->orderBy('id')->get());
    }
@endphp

<div class="container-fluid py-2">
    <div class="banner-mountain-bg rounded-3 px-4 py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="height: 48px; width: auto; background: #fff; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    SIMONEV / REALISASI KINERJA
                </div>
                <h4 class="fw-bold mb-1 text-white">Tambah Realisasi Kinerja Pegawai</h4>
                <div style="font-size: 0.84rem; color: #e2e8f0;">
                    Catat capaian kinerja pegawai dan evaluasi kegiatan Diskominfo Kota Tomohon.
                </div>
            </div>
        </div>
        <div>
            @if(\Illuminate\Support\Facades\Route::has('realisasi.index'))
                <a href="{{ route('realisasi.index') }}" class="btn btn-light btn-sm fw-semibold text-primary px-3">
                    &larr; Kembali
                </a>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="{{ route('realisasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="kegiatan_id" class="form-label fw-semibold">Pilih Kegiatan <span class="text-danger">*</span></label>
                    <select name="kegiatan_id" id="kegiatan_id" class="form-select" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        @foreach($kegiatansList as $keg)
                            @php
                                $kId = $keg->id ?? '';
                                $kKode = $keg->kode ?? ($keg->kode_kegiatan ?? '');
                                $kNama = $keg->nama_kegiatan ?? ($keg->nama ?? 'Kegiatan');
                            @endphp
                            <option value="{{ $kId }}" {{ old('kegiatan_id') == $kId ? 'selected' : '' }}>
                                {{ $kKode ? $kKode . ' - ' : '' }}{{ $kNama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="kinerja_pegawai" class="form-label fw-semibold">Kinerja Pegawai <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="kinerja_pegawai"
                        id="kinerja_pegawai"
                        class="form-control"
                        value="{{ old('kinerja_pegawai') }}"
                        placeholder="Contoh: Penyusunan dokumen tepat waktu & koordinasi aktif"
                        required
                    >
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="nilai_capaian" class="form-label fw-semibold">Nilai Capaian Kinerja (0–100) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            max="100"
                            name="nilai_capaian"
                            id="nilai_capaian"
                            class="form-control"
                            value="{{ old('nilai_capaian') }}"
                            placeholder="Contoh: 92.5"
                            required
                        >
                        <div class="form-text">Predikat otomatis: 92–100 (A - Sangat Baik), 75–91 (Baik), 50–74 (Cukup).</div>
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal Realisasi</label>
                        <input
                            type="date"
                            name="tanggal"
                            id="tanggal"
                            class="form-control"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                    <textarea
                        name="keterangan"
                        id="keterangan"
                        rows="3"
                        class="form-control"
                        placeholder="Catatan capaian kinerja pegawai..."
                    >{{ old('keterangan') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    @if(\Illuminate\Support\Facades\Route::has('realisasi.index'))
                        <a href="{{ route('realisasi.index') }}" class="btn btn-light border px-4">Batal</a>
                    @endif
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Realisasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection