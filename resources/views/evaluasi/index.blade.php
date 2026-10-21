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

    /* BADGE KATEGORI EVALUASI */
    .badge-kategori {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .kat-sangat-baik { background-color: #D1FAE5; color: #059669; border: 1px solid #A7F3D0; }
    .kat-baik        { background-color: #E0F2FE; color: #0284C7; border: 1px solid #BAE6FD; }
    .kat-cukup       { background-color: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
    .kat-kurang      { background-color: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }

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
        border-bottom: 2.5px solid #93C5FD !important;
    }

    /* GARIS PEMBATAS ANTAR BARIS DATA */
    .tbl-kegiatan-clean tbody td {
        border-bottom: 1px solid #CBD5E1 !important;
        padding: 14px 12px !important;
        vertical-align: middle;
    }

    .tbl-kegiatan-clean tbody tr:last-child td {
        border-bottom: none !important;
    }

    .tbl-kegiatan-clean tbody tr:hover {
        background-color: #F8FAFC !important;
    }
</style>

<div class="content-card">
    <form method="GET" action="{{ route('evaluasi.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <div class="search-input-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kegiatan..." class="input-search">
            </div>

            <select name="bidang_id" class="select-filter">
                <option value="">Semua bidang</option>
                @if(isset($bidangs))
                    @foreach($bidangs as $b)
                        <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>{{ $b->nama ?? $b->nama_bidang }}</option>
                    @endforeach
                @endif
            </select>

            <button type="submit" class="btn-filter-submit"><i class="bi bi-funnel-fill"></i> Filter</button>
            <a href="{{ route('evaluasi.index') }}" class="btn-filter-reset">Reset</a>
        </div>
    </form>
</div>

<div class="content-card" style="padding: 0; overflow: hidden; border-radius: 16px; border: 1px solid #CBD5E1; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);">
    <div class="table-responsive">
        <table class="tbl-kegiatan-clean" style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">NO</th>
                    <th style="width: 130px; white-space: nowrap;">KODE KEGIATAN</th>
                    <th>NAMA KEGIATAN</th>
                    <th style="width: 120px; white-space: nowrap;">TARGET</th>
                    <th style="width: 140px;">CAPAIAN TARGET</th>
                    <th style="width: 130px;">KATEGORI</th>
                    <th style="width: 150px;">SERAPAN ANGGARAN</th>
                    <th style="width: 90px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @php $listData = $evaluasis ?? $evaluasi ?? []; @endphp
                @forelse($listData as $e)
                @php
                    $kode = $e->kegiatan->kode ?? $e->kegiatan->kode_kegiatan ?? $e->kode ?? '-';
                    $badgeClass = 'badge-def';
                    if (str_starts_with($kode, 'APT')) $badgeClass = 'badge-apt';
                    elseif (str_starts_with($kode, 'INF')) $badgeClass = 'badge-inf';
                    elseif (str_starts_with($kode, 'IKP')) $badgeClass = 'badge-ikp';
                    elseif (str_starts_with($kode, 'SEK')) $badgeClass = 'badge-sek';

                    $capaianVal = (float)($e->capaian_target ?? $e->persentase_target ?? 0);
                    $serapanVal = (float)($e->serapan_anggaran ?? $e->persentase_anggaran ?? 0);

                    // Kategori evaluasi
                    $kategoriText = $e->kategori ?? 'Cukup';
                    $katClass = 'kat-cukup';
                    if ($capaianVal >= 90) { $kategoriText = 'Sangat Baik'; $katClass = 'kat-sangat-baik'; }
                    elseif ($capaianVal >= 70) { $kategoriText = 'Baik'; $katClass = 'kat-baik'; }
                    elseif ($capaianVal < 50) { $kategoriText = 'Kurang'; $katClass = 'kat-kurang'; }

                    $barCapaianClass = $capaianVal >= 90 ? 'pg-fill-green' : ($capaianVal >= 60 ? 'pg-fill-blue' : 'pg-fill-amber');
                    $barSerapanClass = $serapanVal >= 90 ? 'pg-fill-green' : ($serapanVal >= 60 ? 'pg-fill-blue' : 'pg-fill-amber');
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #94A3B8;">{{ $loop->iteration }}</td>
                    <td style="white-space: nowrap;">
                        <span class="badge-code {{ $badgeClass }}">{{ $kode }}</span>
                    </td>
                    <td>
                        <strong style="color: #1E293B; font-weight: 700; display: block;">{{ $e->kegiatan->nama ?? $e->kegiatan->nama_kegiatan ?? $e->nama_kegiatan ?? '-' }}</strong>
                        <small style="color: #64748B;">Pagu: Rp {{ number_format($e->kegiatan->anggaran ?? $e->pagu ?? 0, 0, ',', '.') }}</small>
                    </td>
                    <td style="white-space: nowrap;">
                        <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: #334155;">
                            {{ $e->target_label ?? '100%' }}
                        </span>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar-colorful"><div class="{{ $barCapaianClass }}" style="height: 100%; width: {{ $capaianVal }}%;"></div></div>
                            <span style="font-weight: 800; font-size: 12px; color: #2563EB;">{{ number_format($capaianVal, 2) }}%</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge-kategori {{ $katClass }}">
                            <i class="bi bi-award-fill"></i> {{ $kategoriText }}
                        </span>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar-colorful"><div class="{{ $barSerapanClass }}" style="height: 100%; width: {{ $serapanVal }}%;"></div></div>
                            <span style="font-weight: 800; font-size: 12px; color: #059669;">{{ number_format($serapanVal, 2) }}%</span>
                        </div>
                    </td>
                    <td class="action-btn-group">
                        @if(Route::has('evaluasi.show'))
                            <a href="{{ route('evaluasi.show', $e->id ?? 1) }}" class="btn-act btn-act-view" title="Detail Evaluasi"><i class="bi bi-eye"></i></a>
                        @else
                            <a href="#" class="btn-act btn-act-view" title="Detail Evaluasi"><i class="bi bi-eye"></i></a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align: center; padding: 40px; color: #64748B;">Belum ada data evaluasi kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection