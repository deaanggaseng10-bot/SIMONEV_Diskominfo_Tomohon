@extends('layouts.app')

@section('content')
@php
    $__rawRole = strtolower(trim((string) (auth()->user()->role ?? '')));
    $__role = match ($__rawRole) {
        'admin', 'administrator', 'superadmin', 'super_admin' => 'administrator',
        'operator', 'operator_bidang', 'operator bidang', 'op_bidang' => 'operator',
        'pimpinan', 'kepala_dinas', 'kadis' => 'pimpinan',
        default => str_replace(' ', '_', $__rawRole),
    };
    $canManage = in_array($__role, ['administrator', 'operator'], true);

    $kegMaster = \Illuminate\Support\Facades\Schema::hasTable('kegiatans')
        ? collect(\Illuminate\Support\Facades\DB::table('kegiatans')->orderBy('id')->get())
        : collect();

    $bidangMap = [];
    foreach (['bidangs', 'bidang'] as $bTbl) {
        if (\Illuminate\Support\Facades\Schema::hasTable($bTbl)) {
            foreach (\Illuminate\Support\Facades\DB::table($bTbl)->get() as $bRow) {
                if (isset($bRow->id)) {
                    $bidangMap[$bRow->id] = $bRow->nama_bidang ?? ($bRow->nama ?? ($bRow->bidang ?? '-'));
                }
            }
            break;
        }
    }

    $rawCollection = collect($dokumentasis ?? ($data ?? collect()));
    if ($rawCollection->isEmpty()) {
        foreach (['dokumentasis', 'dokumentasi'] as $tName) {
            if (\Illuminate\Support\Facades\Schema::hasTable($tName)) {
                $rawCollection = collect(\Illuminate\Support\Facades\DB::table($tName)->orderBy('id')->get());
                break;
            }
        }
    }

    $normalizedDokRows = $rawCollection->filter(fn($r) => is_object($r) || is_array($r))->map(fn($r) => (object) $r);
    $byKegId = $normalizedDokRows->keyBy(fn($r) => $r->kegiatan_id ?? ($r->id_kegiatan ?? null));
    $byNama = $normalizedDokRows->keyBy(fn($r) => strtolower(trim((string) ($r->nama_kegiatan ?? ($r->nama ?? '')))));

    $extractFotoUrl = function (?object $dokObj, ?object $kegObj): ?string {
        $candidates = [
            $dokObj->foto ?? null,
            $dokObj->gambar ?? null,
            $dokObj->file_foto ?? null,
            $dokObj->dokumentasi ?? null,
            $dokObj->file ?? null,
            $dokObj->path ?? null,
            $kegObj->foto ?? null,
            $kegObj->gambar ?? null,
        ];
        foreach ($candidates as $val) {
            if (!is_string($val) || trim($val) === '') {
                continue;
            }
            $clean = ltrim(trim($val), '/');
            if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
                return $clean;
            }
            if (file_exists(public_path($clean))) {
                return asset($clean);
            }
            if (file_exists(public_path('storage/' . $clean))) {
                return asset('storage/' . $clean);
            }
            if (!str_starts_with($clean, 'storage/') && !str_starts_with($clean, 'images/')) {
                if (file_exists(public_path('storage/dokumentasi/' . $clean))) {
                    return asset('storage/dokumentasi/' . $clean);
                }
                if (file_exists(public_path('images/' . $clean))) {
                    return asset('images/' . $clean);
                }
            }
        }
        return null;
    };

    if ($kegMaster->isNotEmpty()) {
        $displayRows = $kegMaster->values()->map(function ($keg, $idx) use ($byKegId, $byNama, $bidangMap, $extractFotoUrl) {
            $kObj = is_object($keg) ? $keg : (object) $keg;
            $kId = $kObj->id ?? null;
            $kNama = $kObj->nama_kegiatan ?? ($kObj->nama ?? ($kObj->judul ?? '-'));
            $match = ($kId !== null ? $byKegId->get($kId) : null) ?? $byNama->get(strtolower(trim((string) $kNama)));

            $kode = $kObj->kode
                ?? ($kObj->kode_kegiatan
                ?? ($kObj->kode_sub_kegiatan
                ?? ($match->kode
                ?? ($match->kode_kegiatan ?? ('2.16.01.2.01.' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT))))));

            $bidangRaw = $match->bidang
                ?? ($match->nama_bidang
                ?? ($kObj->bidang
                ?? ($kObj->nama_bidang
                ?? ($kObj->unit_kerja ?? null))));
            if (empty($bidangRaw)) {
                $bId = $match->bidang_id ?? ($kObj->bidang_id ?? null);
                $bidangRaw = ($bId && isset($bidangMap[$bId])) ? $bidangMap[$bId] : 'Sekretariat';
            }

            $keterangan = $match->keterangan
                ?? ($match->deskripsi
                ?? ($match->judul_dokumentasi
                ?? ($kObj->keterangan ?? 'Dokumentasi pelaksanaan kegiatan Diskominfo Kota Tomohon')));

            return (object) [
                'id' => $match->id ?? $kId,
                'kode' => $kode,
                'nama_kegiatan' => $kNama,
                'bidang' => $bidangRaw,
                'foto_url' => $extractFotoUrl($match, $kObj),
                'keterangan' => $keterangan,
            ];
        });
    } else {
        $displayRows = $normalizedDokRows->values()->map(function ($item, $idx) use ($bidangMap, $extractFotoUrl) {
            $bidangRaw = $item->bidang ?? ($item->nama_bidang ?? null);
            if (empty($bidangRaw)) {
                $bId = $item->bidang_id ?? null;
                $bidangRaw = ($bId && isset($bidangMap[$bId])) ? $bidangMap[$bId] : 'Sekretariat';
            }
            return (object) [
                'id' => $item->id ?? null,
                'kode' => $item->kode ?? ($item->kode_kegiatan ?? ('2.16.01.2.01.' . str_pad((string) ($idx + 1), 4, '0', STR_PAD_LEFT))),
                'nama_kegiatan' => $item->nama_kegiatan ?? ($item->nama ?? '-'),
                'bidang' => $bidangRaw,
                'foto_url' => $extractFotoUrl($item, null),
                'keterangan' => $item->keterangan ?? ($item->deskripsi ?? 'Dokumentasi kegiatan Diskominfo Kota Tomohon'),
            ];
        });
    }
@endphp

<div class="container-fluid py-2">
    <div class="banner-mountain-bg rounded-3 px-4 py-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-3 text-white shadow-sm">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/kota Tomohon.jpeg') }}" alt="Logo Tomohon" style="height: 46px; width: auto; background: #fff; padding: 3px; border-radius: 6px;" onerror="this.style.display='none'">
            <div>
                <div class="text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.08em; color: #cbd5e1;">
                    SIMONEV / Dokumentasi Kegiatan
                </div>
                <h5 class="fw-bold mb-1 text-white">Dokumentasi Kegiatan</h5>
                <div style="font-size: 0.84rem; color: #e2e8f0;">Arsip foto dan bukti dokumentasi pelaksanaan kegiatan Diskominfo Kota Tomohon.</div>
            </div>
        </div>
        <div class="text-end d-none d-md-block">
            <div style="font-size: 0.74rem; color: #cbd5e1;">Bersama</div>
            <div class="fw-bold text-warning">Menuju Tomohon Digital</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h6 class="mb-0 fw-bold">Data Dokumentasi Kegiatan ({{ $displayRows->count() }} Data)</h6>
            @if($canManage && \Illuminate\Support\Facades\Route::has('dokumentasi.create'))
                <a href="{{ route('dokumentasi.create') }}" class="btn btn-sm btn-primary fw-semibold px-3">
                    <i class="bi bi-camera me-1"></i> Tambah Dokumentasi
                </a>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 55px;">NO</th>
                            <th style="width: 145px;">KODE</th>
                            <th>NAMA KEGIATAN</th>
                            <th>BIDANG</th>
                            <th class="text-center" style="width: 130px;">FOTO DOKUMENTASI</th>
                            <th>KETERANGAN / BUKTI</th>
                            <th class="text-center" style="width: 175px;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($displayRows->values() as $idx => $item)
                            @php
                                $rowId = $item->id ?? null;
                            @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $item->kode ?? '-' }}</span></td>
                                <td class="fw-semibold">{{ $item->nama_kegiatan ?? '-' }}</td>
                                <td>{{ $item->bidang ?? '-' }}</td>
                                <td class="text-center">
                                    @if(!empty($item->foto_url))
                                        <a href="{{ $item->foto_url }}" target="_blank" title="Lihat Foto Penuh">
                                            <img
                                                src="{{ $item->foto_url }}"
                                                alt="Dokumentasi {{ $item->nama_kegiatan }}"
                                                style="width: 76px; height: 50px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;"
                                            >
                                        </a>
                                    @else
                                        <div class="d-inline-flex flex-column align-items-center justify-content-center bg-light border rounded" style="width: 76px; height: 50px; color: #64748b; font-size: 0.7rem;">
                                            <i class="bi bi-image fs-6"></i>
                                            <span>Belum ada foto</span>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    @if($canManage)
                                        <div class="d-flex justify-content-center gap-1">
                                            @if($rowId && \Illuminate\Support\Facades\Route::has('dokumentasi.show'))
                                                <a href="{{ route('dokumentasi.show', $rowId) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                            @elseif($rowId && \Illuminate\Support\Facades\Route::has('kegiatan.show'))
                                                <a href="{{ route('kegiatan.show', $rowId) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                            @endif
                                            @if($rowId && \Illuminate\Support\Facades\Route::has('dokumentasi.edit'))
                                                <a href="{{ route('dokumentasi.edit', $rowId) }}" class="btn btn-sm btn-warning text-dark">Edit</a>
                                            @endif
                                            @if($rowId && \Illuminate\Support\Facades\Route::has('dokumentasi.destroy'))
                                                <form action="{{ route('dokumentasi.destroy', $rowId) }}" method="POST" onsubmit="return confirm('Hapus dokumentasi ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">Lihat Saja</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data dokumentasi kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection