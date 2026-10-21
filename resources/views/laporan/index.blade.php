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
    .badge-apt { background-color: #E0F2FE; color: #0284C7; border: 1px solid #BAE6FD; }
    .badge-inf { background-color: #D1FAE5; color: #059669; border: 1px solid #A7F3D0; }
    .badge-ikp { background-color: #F3E8FF; color: #9333EA; border: 1px solid #E9D5FF; }
    .badge-sek { background-color: #FEF3C7; color: #D97706; border: 1px solid #FDE68A; }
    .badge-def { background-color: #E2E8F0; color: #475569; border: 1px solid #CBD5E1; }

    /* BADGE STATUS */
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

    /* GARIS PEMBATAS ANTAR BARIS DATA KENTARA */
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

    /* CHIP DOKUMEN & USER */
    .doc-file-chip {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1D4ED8;
        padding: 5px 12px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s;
    }
    .doc-file-chip:hover {
        background: #2563EB;
        color: #FFFFFF;
    }

    .user-input-chip {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #334155;
        padding: 5px 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
</style>

<div class="content-card">
    <form method="GET" action="{{ route('laporan.index') }}" class="filter-action-bar">
        <div class="filter-left">
            <select name="bidang_id" class="select-filter">
                <option value="">Semua Bidang</option>
                @if(isset($bidangs))
                    @foreach($bidangs as $b)
                        <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>{{ $b->nama ?? $b->nama_bidang }}</option>
                    @endforeach
                @endif
            </select>

            <select name="tahun" class="select-filter">
                <option value="2026" {{ request('tahun', '2026') == '2026' ? 'selected' : '' }}>Tahun 2026</option>
                <option value="2025" {{ request('tahun') == '2025' ? 'selected' : '' }}>Tahun 2025</option>
            </select>

            <button type="submit" class="btn-filter-submit"><i class="bi bi-funnel-fill"></i> Tampilkan</button>
        </div>

        <div class="filter-right">
            @if(Route::has('laporan.cetak'))
                <a href="{{ route('laporan.cetak', ['bidang_id' => request('bidang_id'), 'tahun' => request('tahun')]) }}" target="_blank" class="btn-add-kegiatan" style="background: #2563EB;">
                    <i class="bi bi-printer-fill"></i> Cetak PDF / Print
                </a>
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
                    <th style="width: 130px; white-space: nowrap;">KODE</th>
                    <th>NAMA KEGIATAN</th>
                    <th>BIDANG</th>
                    <th style="width: 130px;">PROGRES</th>
                    <th style="width: 130px;">CAPAIAN</th>
                    <th style="width: 120px;">STATUS</th>
                    <th style="width: 160px;">DOKUMEN BUKTI</th>
                    <th style="width: 200px;">DIBUAT OLEH</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    // Ambil data laporan atau ambil dari variabel ketersediaan kegiatan
                    $listData = $laporans ?? $kegiatans ?? $kegiatan ?? []; 
                @endphp
                @forelse($listData as $l)
                @php
                    $kode = $l->kode ?? $l->kode_kegiatan ?? ($l->kegiatan->kode ?? $l->kegiatan->kode_kegiatan ?? '-');
                    $badgeClass = 'badge-def';
                    if (str_starts_with($kode, 'APT')) $badgeClass = 'badge-apt';
                    elseif (str_starts_with($kode, 'INF')) $badgeClass = 'badge-inf';
                    elseif (str_starts_with($kode, 'IKP')) $badgeClass = 'badge-ikp';
                    elseif (str_starts_with($kode, 'SEK')) $badgeClass = 'badge-sek';

                    $statusRaw = strtolower(str_replace(' ', '_', $l->status ?? $l->kegiatan->status ?? 'berjalan'));
                    $statusClass = 'status-' . $statusRaw;
                    $statusLabel = str_replace('_', ' ', $l->status ?? $l->kegiatan->status ?? 'Berjalan');

                    $progresVal = (float)($l->progres ?? $l->persentase_progres ?? 0);
                    $capaianVal = (float)($l->capaian ?? $l->capaian_target ?? 0);

                    $barProgresClass = $progresVal >= 100 ? 'pg-fill-green' : ($progresVal >= 40 ? 'pg-fill-blue' : 'pg-fill-amber');
                    $barCapaianClass = $capaianVal >= 100 ? 'pg-fill-green' : ($capaianVal >= 40 ? 'pg-fill-blue' : 'pg-fill-amber');

                    // Penanganan Nama User Pembuat/Pengunggah
                    $pembuatName = 'Administrator SIMONEV';
                    if (is_object($l->user) && isset($l->user->name)) { $pembuatName = $l->user->name; }
                    elseif (is_object($l->user) && isset($l->user->nama)) { $pembuatName = $l->user->nama; }
                    elseif (isset($l->pembuat) && is_string($l->pembuat)) { $pembuatName = $l->pembuat; }

                    // Penanganan File Dokumen Lampiran
                    $namaFile = $l->dokumen_nama ?? $l->file_dokumen ?? $l->kegiatan->file ?? null;
                    $urlFile  = $l->dokumen_url ?? ($namaFile ? asset('uploads/dokumentasi/' . $namaFile) : null);
                @endphp
                <tr>
                    <td style="text-align: center; font-weight: 700; color: #94A3B8;">{{ $loop->iteration }}</td>
                    <td style="white-space: nowrap;">
                        <span class="badge-code {{ $badgeClass }}">{{ $kode }}</span>
                    </td>
                    <td>
                        <strong style="color: #1E293B; font-weight: 700; display: block;">{{ $l->nama ?? $l->nama_kegiatan ?? $l->kegiatan->nama ?? '-' }}</strong>
                        <small style="color: #64748B;">Pagu: Rp {{ number_format($l->anggaran ?? $l->pagu ?? $l->kegiatan->anggaran ?? 0, 0, ',', '.') }}</small>
                    </td>
                    <td>
                        <span style="background: #F1F5F9; color: #334155; padding: 4px 10px; border-radius: 12px; font-weight: 600; font-size: 12px;">
                            {{ $l->bidang->nama ?? $l->bidang->nama_bidang ?? $l->kegiatan->bidang->nama ?? 'Sekretariat' }}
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
                    <td>
                        <span class="badge-status {{ $statusClass }}">
                            <i class="bi bi-circle-fill" style="font-size: 6px;"></i> {{ $statusLabel }}
                        </span>
                    </td>
                    <td>
                        @if($urlFile || $namaFile)
                            <a href="{{ $urlFile ?? '#' }}" target="_blank" class="doc-file-chip" title="Lihat Berkas Dokumen">
                                <i class="bi bi-file-earmark-pdf-fill" style="color: #DC2626;"></i> Lihat Berkas
                            </a>
                        @else
                            <span style="color: #94A3B8; font-size: 12px; font-style: italic;">
                                <i class="bi bi-file-earmark-x"></i> Belum ada file
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="user-input-chip">
                            <i class="bi bi-person-circle" style="color: #2563EB;"></i> {{ $pembuatName }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align: center; padding: 40px; color: #64748B;">Belum ada data rekapitulasi laporan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection