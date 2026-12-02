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
    <title>Laporan Rekapitulasi SIMONEV Diskominfo Kota Tomohon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #111;
            margin: 20px;
        }

        /* KOP SURAT RESMI */
        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .kop-logo {
            width: 70px;
            height: auto;
            margin-right: 15px;
        }

        .kop-text h3 {
            font-size: 14px;
            font-weight: normal;
            margin: 0;
            text-transform: uppercase;
        }

        .kop-text h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 2px 0;
            text-transform: uppercase;
        }

        .kop-text p {
            font-size: 10px;
            margin: 0;
            color: #444;
        }

        /* JUDUL LAPORAN */
        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-laporan h4 {
            font-size: 14px;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            text-decoration: underline;
        }

        /* TABEL DATA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table th, table td {
            border: 1px solid #333;
            padding: 8px 6px;
            text-align: left;
            font-size: 11px;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }

        /* LEMBAR TANDA TANGAN */
        .ttd-box {
            float: right;
            width: 260px;
            text-align: center;
            margin-top: 30px;
        }

        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Tombol Aksi di Tampilan Preview -->
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 8px 18px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
            🖨️ Cetak / Print
        </button>
        <button onclick="window.close()" style="padding: 8px 18px; background: #64748b; color: #fff; border: none; border-radius: 6px; cursor: pointer; margin-left: 8px;">
            Tutup
        </button>
    </div>

    <!-- Kop Surat Resmi Diskominfo Tomohon -->
    <div class="kop-surat">
        <img src="{{ asset('images/Kota Tomohon.jpeg') }}" class="kop-logo" alt="Logo Tomohon" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/8/82/Lambang_Kota_Tomohon.png/180px-Lambang_Kota_Tomohon.png';">
        <div class="kop-text">
            <h3>Pemerintah Kota Tomohon</h3>
            <h2>Dinas Komunikasi dan Informatika</h2>
            <p>Jl. Raya Tomohon, Paslaten Satu, Kec. Tomohon Timur, Kota Tomohon, Sulawesi Utara</p>
            <p>Email: diskominfo@tomohon.go.id · Website: diskominfo.tomohon.go.id</p>
        </div>
    </div>

    <!-- Judul Laporan -->
    <div class="judul-laporan">
        <h4>Laporan Rekapitulasi Monitoring & Evaluasi (SIMONEV)</h4>
        <p style="margin: 4px 0 0 0; font-size: 11px;">
            Filter: {{ $bidangSelected ? ($bidangSelected->nama ?? $bidangSelected->nama_bidang) : 'Semua Bidang' }} · Tahun {{ $tahun }}
        </p>
    </div>

    <!-- Tabel Rekapitulasi -->
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 80px;">Kode</th>
                <th>Nama Kegiatan</th>
                <th>Bidang</th>
                <th style="width: 70px;">Progres</th>
                <th style="width: 70px;">Capaian</th>
                <th style="width: 80px;">Status</th>
                <th>Pengunggah / Pelapor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $l)
            @php
                $pembuat = 'Administrator SIMONEV';
                if (isset($l->user) && is_object($l->user)) {
                    $pembuat = $l->user->name ?? $l->user->nama ?? $pembuat;
                } elseif (isset($l->pelapor) && is_string($l->pelapor)) {
                    $pembuat = $l->pelapor;
                }
            @endphp
            <tr>
                <td style="text-align: center;">{{ $loop->iteration }}</td>
                <td style="text-align: center; font-weight: bold;">{{ $l->kode ?? $l->kode_kegiatan ?? '-' }}</td>
                <td>{{ $l->nama ?? $l->nama_kegiatan ?? '-' }}</td>
                <td>{{ $l->bidang->nama ?? $l->bidang->nama_bidang ?? 'Sekretariat' }}</td>
                <td style="text-align: center;">{{ number_format((float)($l->progres ?? $l->persentase_progres ?? 0), 2) }}%</td>
                <td style="text-align: center;">{{ number_format((float)($l->capaian ?? $l->capaian_target ?? 0), 2) }}%</td>
                <td style="text-align: center; text-transform: capitalize;">{{ str_replace('_', ' ', $l->status ?? 'Berjalan') }}</td>
                <td>{{ $pembuat }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px;">Belum ada data rekapitulasi laporan untuk dicetak.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Resmi -->
    <div class="ttd-box">
        <p>Tomohon, {{ date('d F Y') }}</p>
        <p style="margin-top: -8px;"><strong>Kepala Dinas Kominfo Kota Tomohon</strong></p>
        <div style="height: 60px;"></div>
        <p style="text-decoration: underline; font-weight: bold; margin-bottom: 2px;">(...................................................)</p>
        <p style="margin: 0;">NIP. ...........................................</p>
    </div>

</body>
</html>