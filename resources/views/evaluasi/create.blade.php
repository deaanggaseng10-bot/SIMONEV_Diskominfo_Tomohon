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

@section('content')
@php
    $daftarKegiatanEvaluasi = $kegiatanList ?? $kegiatans ?? $kegiatan ?? \App\Models\Kegiatan::orderBy('nama_kegiatan')->get();
@endphp
<div class="container-fluid px-4 pt-3 pb-4">
    <div class="p-4 mb-4 text-white rounded-4 shadow-sm d-flex justify-content-between align-items-center flex-wrap"
         style="background: linear-gradient(95deg, #1d4ed8 0%, #2563eb 60%, #3b82f6 100%);">
        <div>
            <h3 class="fw-bold mb-1 text-white" style="font-size: 22px;">Tambah Evaluasi Kegiatan</h3>
            <p class="mb-0 small text-white-50">Catat evaluasi kinerja dan tindak lanjut pelaksanaan kegiatan.</p>
        </div>
        <a href="{{ route('evaluasi.index') }}" class="btn btn-light btn-sm fw-semibold px-3 rounded-3">
            &larr; Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('evaluasi.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Kegiatan <span class="text-danger">*</span></label>
                    <select name="kegiatan_id" class="form-select @error('kegiatan_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kegiatan --</option>
                        @foreach($daftarKegiatanEvaluasi as $keg)
                            @php
                                $kodeKeg = $keg->kode_sub_kegiatan ?: $keg->kode;
                                $namaKeg = $keg->nama_kegiatan ?: ($keg->nama ?? '-');
                                $bidangKeg = $keg->bidangRelasi->nama ?? ($keg->bidang ?? '');
                            @endphp
                            <option value="{{ $keg->id }}" {{ old('kegiatan_id') == $keg->id ? 'selected' : '' }}>
                                {{ $kodeKeg ? '[' . $kodeKeg . '] ' : '' }}{{ $namaKeg }}{{ $bidangKeg ? ' (' . $bidangKeg . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('kegiatan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Evaluasi <span class="text-danger">*</span></label>
                    <textarea name="evaluasi" rows="3" class="form-control @error('evaluasi') is-invalid @enderror" required placeholder="Tuliskan hasil evaluasi kegiatan...">{{ old('evaluasi') }}</textarea>
                    @error('evaluasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan / Rekomendasi</label>
                    <textarea name="keterangan" rows="2" class="form-control" placeholder="Rekomendasi tindak lanjut...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('evaluasi.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan Evaluasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection