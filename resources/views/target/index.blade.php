@extends('layouts.app')

@section('content')
<style>
    /* BADGE KODE KEGIATAN WARNA-WARNI SELARAS */
    .badge-code {
        padding: 6px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    }
    .badge-apt { background-color: #E0F2FE; color: #0284C7; border: 1px solid #BAE6FD; } /* Cyan/Blue */
    .badge-inf { background-color: #D1FAE5; color: #059669; border: 1px solid #A7F3D0; } /* Emerald/Green */
    .badge-ikp { background-color: #F3E8FF; color: #9333EA; border: 1px solid #E9D5FF; } /* Purple */
    .badge-sek { background-color: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; } /* Amber/Orange */
    .badge-def { background-color: #E2E8F0; color: #475569; border: 1px solid #CBD5E1; } /* Slate */

    /* PROGRESS BAR COLORTRAILS */
    .pg-bar-colorful {
        height: 8px;
        border-radius: 10px;
        background: #F1F5F9;
        overflow: hidden;
        margin-bottom: 4px;
    }
    .pg-fill-green { background: linear-gradient(90deg, #10B981, #059669); }
    .pg-fill-blue  { background: linear-gradient(90deg, #3B82F6, #2563EB); }
    .pg-fill-amber { background: linear-gradient(90deg, #F59E0B, #D97706); }

    /* HEADER TABEL */
    .tbl-kegiatan-clean thead tr {
        background-color: #F1F5F9 !important;
    }

    .tbl-kegiatan-clean thead th {
        color: #1E3A8A !important;
        font-weight: 800 !important;
        font-size: 12px !important;
        letter-spacing: 0.5px;
        padding: 16px 12px !important;
        border-bottom: 2.5px solid #93C5FD !important; /* Garis header utama */
    }

    /* GARIS PEMBATAS ANTAR BARIS DATA (KENTARA & RAPI) */
    .tbl-kegiatan-clean tbody td {
        border-bottom: 1px solid #CBD5E1 !important; /* Garis horizontal antar baris kentara */
        padding: 14px 12px !important;
        vertical-align: middle;
    }

    .tbl-kegiatan-clean tbody tr:last-child td {
        border-bottom: none !important; /* Hilangkan garis di baris paling bawah */
    }

    .tbl-kegiatan-clean tbody tr:hover {
        background-color: #F8FAFC !important;
    }
</style>

<div class="content-card">
    <form method="GET" action="{{ route('target.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <div class="search-input-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari indikator..." class="input-search">
            </div>

            <select name="kegiatan_id" class="select-filter">
                <option value="">Semua kegiatan</option>
                @if(isset($kegiatans))
                    @foreach($kegiatans as $k)
                        <option value="{{ $k->id }}" {{ request('kegiatan_id') == $k->id ? 'selected' : '' }}>{{ $k->nama ?? $k->nama_kegiatan }}</option>
                    @endforeach
                @endif
            </select>

            <button type="submit" class="btn-filter-submit"><i class="bi bi-funnel-fill"></i> Filter</button>
            <a href="{{ route('target.index') }}" class="btn-filter-reset">Reset</a>
        </div>

        <div class="filter-right">
            @if(Route::has('target.create'))
                <a href="{{ route('target.create') }}" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Target</a>
            @else
                <a href="#form-tambah-target" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Target</a>
            @endif
        </div>
    </form>
</div>

<div class="content-card" style="padding: 0; overflow: hidden; border-radius: 16px; border: 1px solid #CBD5E1; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);">
    <div class="table-responsive">
        <table class="tbl-kegiatan-clean" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">NO</th>
                    <th style="width: 140px; white-space: nowrap;">KODE KEGIATAN</th>
                    <th>INDIKATOR KINERJA</th>
                    <th>NAMA KEGIATAN</th>
                    <th style="width: 110px; white-space: nowrap;">TARGET</th>
                    <th style="width: 110px; white-space: nowrap;">REALISASI</th>
                    <th style="width: 140px;">CAPAIAN</th>
                    <th style="width: 100px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @php $listData = $targets ?? $target ?? []; @endphp
                @forelse($listData as $t)
                @php
                    // Hitung total realisasi
                    $totalRealisasi = 0;
                    if (isset($t->realisasi_nilai)) {
                        $totalRealisasi = (float)$t->realisasi_nilai;
                    } elseif (is_iterable($t->realisasi)) {
                        foreach($t->realisasi as $r) {
                            $totalRealisasi += (float)($r->nilai ?? $r['nilai'] ?? 0);
                        }
                    } elseif (is_numeric($t->realisasi)) {
                        $totalRealisasi = (float)$t->realisasi;
                    }

                    $targetNilai = (float)($t->target_nilai ?? $t->target ?? 0);
                    $capaianPct = $targetNilai > 0 ? min(100, round(($totalRealisasi / $targetNilai) * 100, 2)) : 0;
                    if (isset($t->capaian_pct) && $t->capaian_pct > 0) {
                        $capaianPct = (float)$t->capaian_pct;
                    }

                    // Tentukan Kelas Warna Badge berdasarkan Kode
                    $kode = $t->kegiatan->kode ?? $t->kegiatan->kode_kegiatan ?? '-';
                    $badgeClass = 'badge-def';
                    if (str_starts_with($kode, 'APT')) $badgeClass = 'badge-apt';
                    elseif (str_starts_with($kode, 'INF')) $badgeClass = 'badge-inf';
                    elseif (str_starts_with($kode, 'IKP')) $badgeClass = 'badge-ikp';
                    elseif (str_starts_with($kode, 'SEK')) $badgeClass = 'badge-sek';

                    // Tentukan Warna Bar Capaian
                    $barClass = 'pg-fill-amber';
                    if ($capaianPct >= 100) $barClass = 'pg-fill-green';
                    elseif ($capaianPct >= 40) $barClass = 'pg-fill-blue';
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #94A3B8;">{{ $loop->iteration }}</td>
                    <td style="white-space: nowrap;">
                        <span class="badge-code {{ $badgeClass }}">{{ $kode }}</span>
                    </td>
                    <td>
                        <strong style="color: #1E293B; font-weight: 700;">{{ $t->indikator ?? '-' }}</strong>
                    </td>
                    <td>
                        <div style="color: #475569; font-size: 13px; font-weight: 500;">{{ $t->kegiatan->nama ?? $t->kegiatan->nama_kegiatan ?? '-' }}</div>
                    </td>
                    <td style="white-space: nowrap;">
                        <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: #334155;">
                            {{ number_format($targetNilai, 0, ',', '.') }} {{ $t->satuan ?? '' }}
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        <span style="background: #E0EDFF; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: #2563EB;">
                            {{ number_format($totalRealisasi, 0, ',', '.') }} {{ $t->satuan ?? '' }}
                        </span>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar-colorful"><div class="{{ $barClass }}" style="height: 100%; width: {{ $capaianPct }}%;"></div></div>
                            <span style="font-weight: 800; font-size: 12px; color: {{ $capaianPct >= 100 ? '#059669' : ($capaianPct >= 40 ? '#2563EB' : '#D97706') }};">
                                {{ number_format($capaianPct, 2) }}%
                            </span>
                        </div>
                    </td>
                    <td class="action-btn-group">
                        @if(Route::has('target.edit'))
                            <a href="{{ route('target.edit', $t->id) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                        @endif
                        @if(Route::has('target.destroy'))
                            <form action="{{ route('target.destroy', $t->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus target ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-act btn-act-delete" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align: center; padding: 40px; color: #64748B;">Belum ada data target yang ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection