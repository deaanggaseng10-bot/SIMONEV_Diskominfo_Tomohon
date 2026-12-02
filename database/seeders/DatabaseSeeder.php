<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bidang;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Masukkan data bidang secara aman dan pasti
        Bidang::updateOrCreate(['kode' => 'APT'], ['nama' => 'Aplikasi Informatika dan Persandian']);
        Bidang::updateOrCreate(['kode' => 'INF'], ['nama' => 'Infrastruktur TIK']);
        Bidang::updateOrCreate(['kode' => 'IKP'], ['nama' => 'Informasi dan Komunikasi Publik']);
        Bidang::updateOrCreate(['kode' => 'SEK'], ['nama' => 'Sekretariat']);
    }
}