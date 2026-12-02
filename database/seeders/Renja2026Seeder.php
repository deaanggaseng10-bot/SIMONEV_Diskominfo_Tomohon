<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\Target;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class Renja2026Seeder extends Seeder
{
    public function run(): void
    {
        Bidang::syncResmi();

        $sekretariat = Bidang::where('nama', 'Sekretariat')->first();
        $ikp = Bidang::where('nama', 'Layanan Informasi Publik, Hubungan Media & Statistik')->first();
        $egov = Bidang::where('nama', 'Penyelenggaraan e-Government')->first();
        $infopers = Bidang::where('nama', 'Penyelenggaraan Informatika & Persandian')->first();

        $accounts = [
            [
                'email' => 'admin.simonev@tomohon.go.id',
                'name' => 'Administrator SIMONEV',
                'role' => 'operator',
                'bidang_id' => null,
                'password' => 'GantiPasswordAdmin#2026',
            ],
            [
                'email' => 'pimpinan.simonev@tomohon.go.id',
                'name' => 'Pimpinan Diskominfo',
                'role' => 'operator',
                'bidang_id' => null,
                'password' => 'GantiPasswordPimpinan#2026',
            ],
            [
                'email' => 'operator.sekretariat@tomohon.go.id',
                'name' => 'Operator Sekretariat',
                'role' => 'operator',
                'bidang_id' => $sekretariat?->id,
                'password' => 'GantiPasswordSekretariat#2026',
            ],
            [
                'email' => 'operator.ikp@tomohon.go.id',
                'name' => 'Operator Layanan Informasi Publik, Hubungan Media & Statistik',
                'role' => 'operator',
                'bidang_id' => $ikp?->id,
                'password' => 'GantiPasswordIkp#2026',
            ],
            [
                'email' => 'operator.egov@tomohon.go.id',
                'name' => 'Operator Penyelenggaraan e-Government',
                'role' => 'operator',
                'bidang_id' => $egov?->id,
                'password' => 'GantiPasswordEgov#2026',
            ],
            [
                'email' => 'operator.infopers@tomohon.go.id',
                'name' => 'Operator Penyelenggaraan Informatika & Persandian',
                'role' => 'operator',
                'bidang_id' => $infopers?->id,
                'password' => 'GantiPasswordInfopers#2026',
            ],
        ];

        $now = now();
        foreach ($accounts as $acc) {
            $existing = DB::table('users')->where('email', $acc['email'])->first();
            if ($existing) {
                DB::table('users')->where('id', $existing->id)->update([
                    'name' => $acc['name'],
                    'role' => $acc['role'],
                    'bidang_id' => $acc['bidang_id'],
                    'password' => Hash::make($acc['password']),
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('users')->insert([
                    'name' => $acc['name'],
                    'email' => $acc['email'],
                    'role' => $acc['role'],
                    'bidang_id' => $acc['bidang_id'],
                    'password' => Hash::make($acc['password']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Hapus data dummy lama jika ada
        Kegiatan::whereIn('kode', ['APT-001', 'APT-002'])
            ->orWhereIn('nama_kegiatan', ['jaringan', 'rapat'])
            ->delete();

        $rows = [
            ['2.16.01.2.01.0001', 'Penyusunan Dokumen Perencanaan PD', $sekretariat?->id, 6500000, 'Dokumen', 3, 'PAD', '2026-01-05', '2026-06-30', 'Selesai'],
            ['2.16.01.2.01.0007', 'Evaluasi Kinerja Perangkat Daerah', $sekretariat?->id, 5000000, 'Laporan', 1, 'PAD', '2026-02-01', '2026-12-15', 'Berjalan'],
            ['2.16.01.2.02.0001', 'Penyediaan Gaji dan Tunjangan ASN', $sekretariat?->id, 3100000000, 'Orang/bulan', 31, 'DAU', '2026-01-01', '2026-12-31', 'Berjalan'],
            ['2.16.01.2.06.0009', 'Rapat Koordinasi dan Konsultasi SKPD', $sekretariat?->id, 70961687, 'Laporan', 12, 'PAD', '2026-01-10', '2026-12-20', 'Berjalan'],
            ['2.16.01.2.07.0006', 'Pengadaan Peralatan dan Mesin Lainnya', $sekretariat?->id, 300000000, 'Unit', 15, 'PAD', '2026-03-01', '2026-09-30', 'Selesai'],
            ['2.16.02.2.01.0014', 'Relasi Media', $ikp?->id, 2250000000, 'Laporan', 12, 'Insentif Fiskal', '2026-01-05', '2026-12-20', 'Berjalan'],
            ['2.16.02.2.01.0015', 'Kemitraan dengan Komunitas Informasi Masyarakat', $ikp?->id, 55000000, 'Komunitas', 44, 'PAD', '2026-02-01', '2026-11-30', 'Berjalan'],
            ['2.16.02.2.01.0017', 'Pelayanan Informasi Publik', $ikp?->id, 35000000, 'Permohonan', 44, 'PAD', '2026-01-05', '2026-12-20', 'Berjalan'],
            ['2.20.02.2.01.0018', 'Pemenuhan Prinsip Satu Data Indonesia', $ikp?->id, 55000000, '%', 100, 'PAD', '2026-02-01', '2026-12-10', 'Berjalan'],
            ['2.16.03.2.02.0032', 'Koordinasi Pembangunan Aplikasi Khusus SPBE', $egov?->id, 20000000, 'Aplikasi', 2, 'DAU', '2026-02-01', '2026-11-30', 'Berjalan'],
            ['2.16.03.2.02.0035', 'Promosi Literasi SPBE', $egov?->id, 60000000, 'Laporan', 2, 'DAU', '2026-03-01', '2026-11-30', 'Berjalan'],
            ['2.21.02.2.01.0005', 'Pelaksanaan Keamanan Informasi Pemda', $infopers?->id, 35000000, 'Laporan', 2, 'DAU', '2026-02-01', '2026-12-15', 'Berjalan'],
            ['2.16.03.2.02.0024', 'Penyelenggaraan Jaringan Intra Pemda', $egov?->id, 200000000, 'Perangkat Daerah', 15, 'DAU', '2026-01-15', '2026-11-30', 'Berjalan'],
            ['2.16.03.2.02.0033', 'Penyelenggaraan Pusat Kendali Pemda', $infopers?->id, 24000000, 'Laporan', 12, 'DAU', '2026-01-15', '2026-12-20', 'Berjalan'],
            ['2.16.03.2.02.0036', 'Penyediaan Akses Internet', $egov?->id, 700000000, 'Perangkat Daerah', 10, 'DAU', '2026-01-05', '2026-12-20', 'Berjalan'],
        ];

        foreach ($rows as [$kode, $nama, $bId, $pagu, $satuan, $vol, $sumber, $mulai, $selesai, $status]) {
            $bidangNama = Bidang::find($bId)?->nama ?? 'Sekretariat';
            $kegiatan = Kegiatan::updateOrCreate(
                ['kode' => $kode],
                [
                    'kode_sub_kegiatan' => $kode,
                    'nama_kegiatan' => $nama,
                    'bidang_id' => $bId,
                    'bidang' => $bidangNama,
                    'anggaran' => $pagu,
                    'satuan' => $satuan,
                    'target_volume' => $vol,
                    'sumber_dana' => $sumber,
                    'tahun_anggaran' => 2026,
                    'tanggal_mulai' => $mulai,
                    'tanggal_selesai' => $selesai,
                    'status' => $status,
                ]
            );

            if (Schema::hasTable('targets')) {
                Target::updateOrCreate(
                    ['kegiatan_id' => $kegiatan->id],
                    [
                        'uraian_target' => $nama . ' (' . $vol . ' ' . $satuan . ')',
                        'target_volume' => $vol,
                        'nilai' => $vol,
                        'satuan' => $satuan,
                        'status' => 'Aktif',
                    ]
                );
            }
        }
    }
}