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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Laporan SIMONEV - Diskominfo Kota Tomohon</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111827; margin: 24px; }
        .header { text-align: center; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0 0 4px 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 0; font-size: 12px; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background: #eff6ff; font-size: 11px; text-transform: uppercase; }
        .no-print { margin-bottom: 14px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 8px 14px; background: #1d4ed8; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Cetak / Simpan PDF
        </button>
    </div>

    <div class="header">
        <h2>Laporan Monitoring & Evaluasi Kegiatan (SIMONEV)</h2>
        <p>Dinas Komunikasi dan Informatika Kota Tomohon</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kegiatan</th>
                <th>Bidang</th>
                <th>Pagu Kinerja Pegawai</th>
                <th>Capaian</th>
                <th>Capaian Kinerja</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @forelse(($laporans ?? []) as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_sub_kegiatan ?: $item->kode }}</td>
                    <td>{{ $item->nama_kegiatan }}</td>
                    <td>{{ $item->bidangRelasi->nama ?? ($item->bidang ?: 'Sekretariat') }}</td>
                    <td>Rp {{ number_format((float) ($item->pagu_numeric ?? 0), 0, ',', '.') }}</td>
                    <td>{{ number_format((float) ($item->capaian_persen ?? 0), 2, ',', '.') }}%</td>
                    <td>{{ number_format((float) ($item->serapan_persen ?? 0), 2, ',', '.') }}%</td>
                    <td>{{ $item->kategori_label ?? 'Belum dinilai' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">Tidak ada data kegiatan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>