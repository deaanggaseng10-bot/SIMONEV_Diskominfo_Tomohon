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

    /* BADGE STATUS DINAMIS */
    .badge-status {
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-transform: capitalize;
    }
    .status-selesai    { background-color: #D1FAE5; color: #059669; border: 1px solid #A7F3D0; }
    .status-berjalan   { background-color: #E0F2FE; color: #0284C7; border: 1px solid #BAE6FD; }
    .status-tertunda   { background-color: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
    .status-belum_mulai{ background-color: #FEE2E2; color: #DC2626; border: 1px solid #FCA5A5; }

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
    <form method="GET" action="{{ route('kegiatan.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <div class="search-input-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama kegiatan..." class="input-search">
            </div>

            <select name="bidang_id" class="select-filter">
                <option value="">Semua bidang</option>
                @if(isset($bidangs))
                    @foreach($bidangs as $b)
                        <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>{{ $b->nama ?? $b->nama_bidang }}</option>
                    @endforeach
                @endif
            </select>

            <select name="status" class="select-filter">
                <option value="">Semua status</option>
                <option value="belum_mulai" {{ request('status') == 'belum_mulai' ? 'selected' : '' }}>Belum Mulai</option>
                <option value="berjalan" {{ request('status') == 'berjalan' ? 'selected' : '' }}>Berjalan</option>
                <option value="tertunda" {{ request('status') == 'tertunda' ? 'selected' : '' }}>Tertunda</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn-filter-submit"><i class="bi bi-funnel-fill"></i> Filter</button>
            <a href="{{ route('kegiatan.index') }}" class="btn-filter-reset">Reset</a>
        </div>

        <div class="filter-right">
            @if(Route::has('kegiatan.create'))
                <a href="{{ route('kegiatan.create') }}" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Kegiatan</a>
            @else
                <a href="#form-tambah-kegiatan" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Kegiatan</a>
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
                    <th style="width: 130px; white-space: nowrap;">KODE KEGIATAN</th>
                    <th>NAMA KEGIATAN</th>
                    <th>BIDANG</th>
                    <th style="width: 110px;">PERIODE</th>
                    <th style="width: 120px;">STATUS</th>
                    <th style="width: 130px;">PROGRES</th>
                    <th style="width: 140px;">CAPAIAN TARGET</th>
                    <th style="width: 110px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @php $listData = $kegiatans ?? $kegiatan ?? []; @endphp
                @forelse($listData as $k)
                @php
                    $kode = $k->kode ?? $k->kode_kegiatan ?? '-';
                    $badgeClass = 'badge-def';
                    if (str_starts_with($kode, 'APT')) $badgeClass = 'badge-apt';
                    elseif (str_starts_with($kode, 'INF')) $badgeClass = 'badge-inf';
                    elseif (str_starts_with($kode, 'IKP')) $badgeClass = 'badge-ikp';
                    elseif (str_starts_with($kode, 'SEK')) $badgeClass = 'badge-sek';

                    $statusRaw = strtolower(str_replace(' ', '_', $k->status ?? 'belum_mulai'));
                    $statusClass = 'status-' . $statusRaw;
                    $statusLabel = str_replace('_', ' ', $k->status ?? 'Belum Mulai');

                    $progresVal = (float)($k->progres ?? $k->persentase_progres ?? 0);
                    $capaianVal = (float)($k->capaian_target ?? $k->persentase_target ?? 0);

                    $barProgresClass = $progresVal >= 100 ? 'pg-fill-green' : ($progresVal >= 40 ? 'pg-fill-blue' : 'pg-fill-amber');
                    $barCapaianClass = $capaianVal >= 100 ? 'pg-fill-green' : ($capaianVal >= 40 ? 'pg-fill-blue' : 'pg-fill-amber');
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #94A3B8;">{{ $loop->iteration }}</td>
                    <td style="white-space: nowrap;">
                        <span class="badge-code {{ $badgeClass }}">{{ $kode }}</span>
                    </td>
                    <td>
                        <strong style="color: #1E293B; font-weight: 700; display: block;">{{ $k->nama ?? $k->nama_kegiatan ?? '-' }}</strong>
                        <small style="color: #64748B; font-weight: 600;">Rp {{ number_format($k->anggaran ?? $k->pagu ?? 0, 0, ',', '.') }}</small>
                    </td>
                    <td>
                        <span class="bidang-chip" style="background: #F1F5F9; color: #334155; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                            <i class="bi bi-diagram-3-fill"></i> {{ $k->bidang->nama ?? $k->bidang->nama_bidang ?? 'Sekretariat' }}
                        </span>
                    </td>
                    <td class="periode-text" style="font-size: 12px; color: #64748B;">
                        <i class="bi bi-calendar3"></i> 
                        {{ isset($k->tgl_mulai) ? date('d/m/Y', strtotime($k->tgl_mulai)) : '-' }} <br> s/d {{ isset($k->tgl_selesai) ? date('d/m/Y', strtotime($k->tgl_selesai)) : '-' }}
                    </td>
                    <td>
                        <span class="badge-status {{ $statusClass }}">
                            <i class="bi bi-circle-fill" style="font-size: 6px;"></i> {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar-colorful"><div class="{{ $barProgresClass }}" style="height: 100%; width: {{ $progresVal }}%;"></div></div>
                            <span style="font-weight: 800; font-size: 12px; color: #334155;">{{ number_format($progresVal, 2) }}%</span>
                        </div>
                    </td>
                    <td>
                        <div class="pg-wrapper">
                            <div class="pg-bar-colorful"><div class="{{ $barCapaianClass }}" style="height: 100%; width: {{ $capaianVal }}%;"></div></div>
                            <span style="font-weight: 800; font-size: 12px; color: #2563EB;">{{ number_format($capaianVal, 2) }}%</span>
                        </div>
                    </td>
                    <td class="action-btn-group">
                        @if(Route::has('kegiatan.show'))
                            <a href="{{ route('kegiatan.show', $k->id) }}" class="btn-act btn-act-view" title="Detail"><i class="bi bi-eye"></i></a>
                        @endif
                        @if(Route::has('kegiatan.edit'))
                            <a href="{{ route('kegiatan.edit', $k->id) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                        @endif
                        @if(Route::has('kegiatan.destroy'))
                            <form action="{{ route('kegiatan.destroy', $k->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kegiatan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-act btn-act-delete" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align: center; padding: 40px; color: #64748B;">Belum ada data kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection