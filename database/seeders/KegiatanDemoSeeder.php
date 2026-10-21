<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh (fiktif) agar dashboard, grafik, dan laporan langsung terisi.
 * Tanggal dibuat relatif terhadap hari ini.
 */
class KegiatanDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Kegiatan::exists()) {
            return;
        }

        $bidang = Bidang::pluck('id', 'kode');
        $admin = User::where('email', 'admin@simonev.test')->first();
        $op = [
            'IKP' => User::where('email', 'operator.ikp@simonev.test')->first(),
            'APTIKA' => User::where('email', 'operator.aptika@simonev.test')->first(),
            'INFRA' => User::where('email', 'operator.infra@simonev.test')->first(),
            'SEK' => $admin,
        ];
        $pimpinan = User::where('email', 'pimpinan@simonev.test')->first();

        $hari = fn (int $selisih) => now()->addDays($selisih)->startOfDay();

        $kegiatan = [
            [
                'bidang' => 'IKP', 'kode' => 'IKP-001', 'nama' => 'Diseminasi Informasi Publik Melalui Media Sosial',
                'lokasi' => 'Kantor Diskominfo', 'pj' => 'Kepala Bidang IKP', 'mulai' => -120, 'selesai' => 60, 'anggaran' => 150000000, 'dana' => 'APBD',
                'status' => 'berjalan', 'progres' => [[-100, 10, 'Perencanaan konten selesai'], [-60, 35, 'Produksi konten tahap I'], [-20, 65, 'Kampanye layanan publik berjalan']],
                'target' => [['Jumlah konten publikasi', 'konten', 200, [60, 55, 40]], ['Jumlah pengikut baru', 'akun', 5000, [1200, 1500, 900]]],
                'anggaran_real' => [30000000, 35000000, 25000000],
            ],
            [
                'bidang' => 'IKP', 'kode' => 'IKP-002', 'nama' => 'Pembinaan Kelompok Informasi Masyarakat (KIM)',
                'lokasi' => 'Kecamatan se-Kota Tomohon', 'pj' => 'Kasi Layanan Informasi', 'mulai' => -200, 'selesai' => -20, 'anggaran' => 80000000, 'dana' => 'APBD',
                'status' => 'selesai', 'progres' => [[-180, 20, 'Pendataan KIM'], [-120, 60, 'Pelatihan tahap I'], [-30, 100, 'Seluruh pelatihan selesai']],
                'target' => [['Jumlah KIM yang dibina', 'kelompok', 10, [4, 3, 3]]],
                'anggaran_real' => [20000000, 30000000, 28000000],
            ],
            [
                'bidang' => 'APTIKA', 'kode' => 'APT-001', 'nama' => 'Pengembangan Aplikasi Layanan Publik Terpadu',
                'lokasi' => 'Kantor Diskominfo', 'pj' => 'Kepala Bidang Aptika', 'mulai' => -90, 'selesai' => 90, 'anggaran' => 400000000, 'dana' => 'APBD',
                'status' => 'berjalan', 'progres' => [[-80, 15, 'Analisis kebutuhan'], [-40, 40, 'Pengembangan modul inti'], [-5, 55, 'Pengujian internal']],
                'target' => [['Jumlah modul layanan', 'modul', 8, [2, 2]], ['Jumlah OPD terintegrasi', 'OPD', 20, [5, 3]]],
                'anggaran_real' => [90000000, 110000000],
            ],
            [
                'bidang' => 'APTIKA', 'kode' => 'APT-002', 'nama' => 'Penyusunan Satu Data Kota Tomohon',
                'lokasi' => 'Kantor Diskominfo', 'pj' => 'Kasi Statistik Sektoral', 'mulai' => -60, 'selesai' => -5, 'anggaran' => 120000000, 'dana' => 'APBD',
                'status' => 'berjalan', 'progres' => [[-50, 20, 'Koordinasi walidata'], [-15, 45, 'Verifikasi data baru sebagian']],
                'target' => [['Jumlah dataset terpublikasi', 'dataset', 100, [30, 20]]],
                'anggaran_real' => [25000000, 20000000],
            ],
            [
                'bidang' => 'INFRA', 'kode' => 'INF-001', 'nama' => 'Peningkatan Jaringan Internet di Kantor Perangkat Daerah',
                'lokasi' => 'OPD se-Kota Tomohon', 'pj' => 'Kepala Bidang Infrastruktur', 'mulai' => -75, 'selesai' => 30, 'anggaran' => 500000000, 'dana' => 'APBD',
                'status' => 'berjalan', 'progres' => [[-70, 10, 'Survei lokasi'], [-35, 50, 'Pemasangan perangkat tahap I'], [-3, 80, 'Pemasangan tahap II']],
                'target' => [['Jumlah titik jaringan terpasang', 'titik', 40, [15, 12]], ['Uptime jaringan', 'persen', 99, [95]]],
                'anggaran_real' => [180000000, 170000000],
            ],
            [
                'bidang' => 'INFRA', 'kode' => 'INF-002', 'nama' => 'Audit Keamanan Informasi dan Penguatan Persandian',
                'lokasi' => 'Pusat Data Pemkot', 'pj' => 'Kasi Persandian', 'mulai' => 10, 'selesai' => 120, 'anggaran' => 200000000, 'dana' => 'APBD',
                'status' => 'belum_mulai', 'progres' => [],
                'target' => [['Jumlah sistem diaudit', 'sistem', 10, []]],
                'anggaran_real' => [],
            ],
            [
                'bidang' => 'SEK', 'kode' => 'SEK-001', 'nama' => 'Peningkatan Kompetensi SDM Aparatur Bidang TIK',
                'lokasi' => 'Manado dan Tomohon', 'pj' => 'Kasubbag Kepegawaian', 'mulai' => -100, 'selesai' => 45, 'anggaran' => 90000000, 'dana' => 'APBD',
                'status' => 'tertunda', 'progres' => [[-90, 10, 'Penjadwalan pelatihan'], [-40, 25, 'Pelatihan tertunda karena penyesuaian jadwal']],
                'target' => [['Jumlah pegawai mengikuti pelatihan', 'orang', 40, [8]]],
                'anggaran_real' => [12000000],
            ],
        ];

        foreach ($kegiatan as $d) {
            $k = Kegiatan::create([
                'bidang_id' => $bidang[$d['bidang']],
                'created_by' => $admin->id,
                'kode' => $d['kode'],
                'nama' => $d['nama'],
                'deskripsi' => 'Kegiatan contoh (data demo) untuk menguji fitur monitoring dan evaluasi.',
                'lokasi' => $d['lokasi'],
                'penanggung_jawab' => $d['pj'],
                'tanggal_mulai' => $hari($d['mulai']),
                'tanggal_selesai' => $hari($d['selesai']),
                'anggaran' => $d['anggaran'],
                'sumber_dana' => $d['dana'],
                'status' => 'belum_mulai',
                'persen_progres' => 0,
            ]);

            $pelapor = $op[$d['bidang']];

            foreach ($d['progres'] as [$selisih, $persen, $catatan]) {
                $k->riwayatProgres()->create([
                    'user_id' => $pelapor->id,
                    'tanggal' => $hari($selisih),
                    'persentase' => $persen,
                    'catatan' => $catatan,
                ]);
            }

            // Realisasi: tiap target dicatat bertahap; anggaran dibagi pada entri pertama
            $anggaranList = $d['anggaran_real'];
            $urut = 0;
            foreach ($d['target'] as [$indikator, $satuan, $nilai, $realisasiList]) {
                $t = $k->targets()->create([
                    'indikator' => $indikator,
                    'satuan' => $satuan,
                    'nilai_target' => $nilai,
                    'keterangan' => 'Target tahun berjalan',
                ]);
                foreach ($realisasiList as $i => $nilaiReal) {
                    $k->realisasi()->create([
                        'target_id' => $t->id,
                        'user_id' => $pelapor->id,
                        'tanggal' => $hari($d['mulai'] + (int) (($i + 1) * 25)),
                        'nilai' => $nilaiReal,
                        'anggaran' => $anggaranList[$urut] ?? 0,
                        'keterangan' => 'Realisasi tahap '.($i + 1),
                    ]);
                    $urut++;
                }
            }

            // Tanggal realisasi tidak boleh di masa depan
            $k->realisasi()->where('tanggal', '>', now())->update(['tanggal' => now()->subDay()->toDateString()]);

            // Hitung ulang status/progres dari riwayat, lalu pertahankan status "tertunda" bila dipilih
            $k->sinkronkanProgres();
            if ($d['status'] === 'tertunda') {
                $k->update(['status' => 'tertunda']);
            }
        }

        // Contoh catatan evaluasi dari pimpinan
        $k = Kegiatan::where('kode', 'APT-002')->with(['targets' => fn ($q) => $q->withSum('realisasi as realisasi_total', 'nilai')])->first();
        $k->evaluasi()->create([
            'user_id' => $pimpinan->id,
            'periode' => 'Triwulan berjalan',
            'capaian' => $k->capaian,
            'kategori' => kategori_capaian($k->capaian)[0],
            'kendala' => 'Sebagian walidata belum menyerahkan data tepat waktu.',
            'rekomendasi' => 'Lakukan rapat koordinasi dengan walidata dan tetapkan tenggat baru.',
            'tindak_lanjut' => 'Operator bidang menyampaikan jadwal baru pengumpulan data.',
        ]);
    }
}
