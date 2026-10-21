<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        // Nama bidang di bawah adalah CONTOH. Ubah sesuai struktur organisasi resmi lewat menu "Bidang".
        $data = [
            ['kode' => 'SEK', 'nama' => 'Sekretariat', 'deskripsi' => 'Pengelolaan administrasi umum, kepegawaian, dan keuangan dinas.'],
            ['kode' => 'IKP', 'nama' => 'Bidang Informasi dan Komunikasi Publik', 'deskripsi' => 'Layanan informasi publik, diseminasi, dan kemitraan media.'],
            ['kode' => 'APTIKA', 'nama' => 'Bidang Aplikasi dan Informatika', 'deskripsi' => 'Pengembangan aplikasi, layanan SPBE, dan tata kelola data.'],
            ['kode' => 'INFRA', 'nama' => 'Bidang Infrastruktur TIK dan Persandian', 'deskripsi' => 'Jaringan, pusat data, keamanan informasi, dan persandian.'],
        ];

        foreach ($data as $b) {
            Bidang::updateOrCreate(['kode' => $b['kode']], $b);
        }
    }
}
