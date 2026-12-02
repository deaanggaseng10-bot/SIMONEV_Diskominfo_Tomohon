@php
    $__rawUscRole = strtolower(trim((string) (auth()->user()->role ?? '')));
    $__uscRole = match ($__rawUscRole) {
        'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
        'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
        'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
        default => str_replace(' ', '_', $__rawUscRole),
    };
@endphp
@extends('layouts.app')

@section('title', 'Daftar Kegiatan - SIMONEV Kota Tomohon')

@section('content')
@php
    $rawRole = strtolower(trim((string) (auth()->user()->role ?? '')));
    $normRole = match ($rawRole) {
        'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
        'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
        'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
        default => str_replace(' ', '_', $rawRole),
    };
    $canWrite = in_array($normRole, ['administrator', 'operator'], true);

    $resolvePredikat = function ($nilai): array {
        $n = (float) ($nilai ?? 85);
        if ($n >= 92) {
            return ['label' => 'A (Sangat Baik)', 'badge' => 'bg-success text-white'];
        }
        if ($n >= 75) {
            return ['label' => 'Baik', 'badge' => 'bg-primary text-white'];
        }
        if ($n >= 50) {
            return ['label' => 'Cukup', 'badge' => 'bg-warning text-dark'];
        }
        return ['label' => 'Kurang', 'badge' => 'bg-danger text-white'];
    };
@endphp

<style>
    .kegiatan-hero {
        border-radius: 14px;
        overflow: hidden;
        min-height: 112px;
        background:
            linear-gradient(90deg, rgba(16, 36, 74, 0.88) 0%, rgba(22, 52, 102, 0.72) 55%, rgba(16, 36, 74, 0.82) 100%),
            url('{{ asset("images/tomohon2.png") }}') center center / cover no-repeat;
        box-shadow: 0 6px 20px rgba(15, 35, 70, 0.08);
    }
    .kegiatan-table {
        font-size: 0.8125rem;
    }
    .kegiatan-table thead th {
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        padding-top: 0.65rem;
        padding-bottom: 0.65rem;
        white-space: nowrap;
    }
    .kegiatan-table tbody td {
        padding-top: 0.55rem;
        padding-bottom: 0.55rem;
        vertical-align: middle;
    }
    .kegiatan-table .badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
    }
    .kegiatan-table .btn-sm {
        font-size: 0.75rem;
        padding: 0.2rem 0.48rem;
    }
</style>

<div class="container-fluid py-3">
    <div class="kegiatan-hero px-4 py-3 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo_tomohon.png') }}" alt="Logo Tomohon" style="height: 48px; width: auto;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    SIMONEV / KELOLA DATA
                </div>
                <h4 class="fw-bold mb-1 text-white">Daftar Kegiatan</h4>
                <div style="font-size: 0.85rem; color: #e2e8f0;">
                    Kelola dan pantau kinerja pegawai serta capaian kegiatan di sistem SIMONEV Kota Tomohon.
                </div>
            </div>
        </div>
        @if(in_array($__uscRole, ['administrator'], true))
            <a href="{{ route('kegiatan.create') }}" class="btn btn-light fw-semibold text-primary px-3 py-2 shadow-sm">
                + Tambah Kegiatan
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('kegiatan.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari kode, nama kegiatan, atau kinerja pegawai...">
                </div>
                <div class="col-md-3">
                    <select name="bidang" class="form-select">
                        <option value="">Semua Bidang</option>
                        @foreach(($bidangs ?? collect()) as $bdg)
                            <option value="{{ $bdg }}" {{ request('bidang') === $bdg ? 'selected' : '' }}>{{ $bdg }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-light border">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 kegiatan-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 55px;">NO</th>
                            <th style="width: 145px;">KODE</th>
                            <th>NAMA KEGIATAN</th>
                            <th>BIDANG</th>
                            <th>KINERJA PEGAWAI</th>
                            <th>NILAI CAPAIAN</th>
                            <th>STATUS</th>
                            <th class="text-center" style="width: 145px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($kegiatans ?? collect()) as $index => $item)
                            @php
                                $no = method_exists($kegiatans, 'firstItem') ? $kegiatans->firstItem() + $index : $index + 1;
                                $kode = $item->kode ?? $item->kode_kegiatan ?? '-';
                                $nama = $item->nama_kegiatan ?? $item->nama ?? '-';
                                $bidang = $item->bidang ?? '-';
                                $kinerja = $item->kinerja_pegawai ?? 'Pelaksanaan Tugas Pegawai Diskominfo';
                                $nilai = isset($item->nilai_capaian) && $item->nilai_capaian !== null ? (float) $item->nilai_capaian : 85.0;
                                $pred = $resolvePredikat($nilai);
                                $status = $item->status ?? 'Berjalan';
                            @endphp
                            <tr>
                                <td>{{ $no }}</td>
                                <td><span class="badge bg-primary">{{ $kode }}</span></td>
                                <td class="fw-semibold">{{ $nama }}</td>
                                <td>{{ $bidang }}</td>
                                <td>{{ $kinerja }}</td>
                                <td>
                                    <div class="fw-bold">{{ rtrim(rtrim(number_format($nilai, 2, ',', '.'), '0'), ',') }}</div>
                                    <span class="badge {{ $pred['badge'] }}">{{ $pred['label'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ strtolower($status) === 'selesai' ? 'bg-success' : 'bg-info text-dark' }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('kegiatan.show', $item->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                            Detail
                                        </a>
                                        @if(in_array($__uscRole, ['administrator'], true))
                                            <a href="{{ route('kegiatan.edit', $item->id) }}" class="btn btn-sm btn-warning text-dark" title="Edit">
                                                Edit
                                            </a>
                                            <form action="{{ route('kegiatan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if(method_exists($kegiatans ?? null, 'links'))
            <div class="card-footer bg-white border-0">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection