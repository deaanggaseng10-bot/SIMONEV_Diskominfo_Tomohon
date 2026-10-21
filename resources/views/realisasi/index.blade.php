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
    <form method="GET" action="{{ route('realisasi.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <div class="search-input-group">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari keterangan realisasi..." class="input-search">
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
            <a href="{{ route('realisasi.index') }}" class="btn-filter-reset">Reset</a>
        </div>

        <div class="filter-right">
            @if(Route::has('realisasi.create'))
                <a href="{{ route('realisasi.create') }}" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Realisasi</a>
            @else
                <a href="#form-tambah-realisasi" class="btn-add-kegiatan"><i class="bi bi-plus-lg"></i> Tambah Realisasi</a>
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
                    <th style="width: 110px; white-space: nowrap;">TANGGAL</th>
                    <th style="width: 130px; white-space: nowrap;">KODE KEGIATAN</th>
                    <th>NAMA KEGIATAN</th>
                    <th>INDIKATOR</th>
                    <th style="width: 110px; white-space: nowrap;">NILAI</th>
                    <th style="width: 140px; white-space: nowrap;">ANGGARAN</th>
                    <th>KETERANGAN</th>
                    <th style="width: 100px; text-align: center;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @php $listData = $realisasis ?? $realisasi ?? []; @endphp
                @forelse($listData as $r)
                @php
                    $kode = $r->kegiatan->kode ?? $r->kegiatan->kode_kegiatan ?? ($r->target->kegiatan->kode ?? $r->target->kegiatan->kode_kegiatan ?? '-');
                    $badgeClass = 'badge-def';
                    if (str_starts_with($kode, 'APT')) $badgeClass = 'badge-apt';
                    elseif (str_starts_with($kode, 'INF')) $badgeClass = 'badge-inf';
                    elseif (str_starts_with($kode, 'IKP')) $badgeClass = 'badge-ikp';
                    elseif (str_starts_with($kode, 'SEK')) $badgeClass = 'badge-sek';

                    $nilaiVal = (float)($r->nilai ?? $r->nilai_realisasi ?? 0);
                    $anggaranVal = (float)($r->anggaran ?? $r->realisasi_anggaran ?? $r->biaya ?? 0);
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #94A3B8;">{{ $loop->iteration }}</td>
                    <td style="white-space: nowrap;">
                        <span style="background: #F1F5F9; color: #334155; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 12px; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="bi bi-calendar3"></i> {{ isset($r->tanggal) ? date('d/m/Y', strtotime($r->tanggal)) : '-' }}
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        <span class="badge-code {{ $badgeClass }}">{{ $kode }}</span>
                    </td>
                    <td>
                        <strong style="color: #1E293B; font-weight: 700;">{{ $r->kegiatan->nama ?? $r->kegiatan->nama_kegiatan ?? ($r->target->kegiatan->nama ?? '-') }}</strong>
                    </td>
                    <td>
                        <div style="color: #475569; font-size: 13px; font-weight: 500;">{{ $r->target->indikator ?? $r->indikator ?? '-' }}</div>
                    </td>
                    <td style="white-space: nowrap;">
                        <span style="background: #F1F5F9; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: #334155;">
                            {{ number_format($nilaiVal, 2, ',', '.') }}
                        </span>
                    </td>
                    <td style="white-space: nowrap;">
                        <span style="background: #E0EDFF; padding: 4px 10px; border-radius: 8px; font-weight: 700; color: #2563EB;">
                            Rp {{ number_format($anggaranVal, 0, ',', '.') }}
                        </span>
                    </td>
                    <td>
                        <div style="color: #475569; font-size: 13px; font-weight: 500;">{{ $r->keterangan ?? $r->catatan ?? '-' }}</div>
                    </td>
                    <td class="action-btn-group">
                        @if(Route::has('realisasi.edit'))
                            <a href="{{ route('realisasi.edit', $r->id) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                        @endif
                        @if(Route::has('realisasi.destroy'))
                            <form action="{{ route('realisasi.destroy', $r->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data realisasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-act btn-act-delete" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align: center; padding: 40px; color: #64748B;">Belum ada data realisasi yang dicatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection