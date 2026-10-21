<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $bidang = Bidang::pluck('id', 'kode');

        $akun = [
            ['name' => 'Administrator SIMONEV', 'email' => 'admin@simonev.test', 'role' => 'administrator', 'jabatan' => 'Administrator Sistem', 'bidang' => 'SEK', 'password' => 'Admin@12345'],
            ['name' => 'Operator Informasi dan Komunikasi Publik', 'email' => 'operator.ikp@simonev.test', 'role' => 'operator', 'jabatan' => 'Operator Bidang IKP', 'bidang' => 'IKP', 'password' => 'Operator@12345'],
            ['name' => 'Operator Aplikasi dan Informatika', 'email' => 'operator.aptika@simonev.test', 'role' => 'operator', 'jabatan' => 'Operator Bidang Aptika', 'bidang' => 'APTIKA', 'password' => 'Operator@12345'],
            ['name' => 'Operator Infrastruktur TIK', 'email' => 'operator.infra@simonev.test', 'role' => 'operator', 'jabatan' => 'Operator Bidang Infrastruktur', 'bidang' => 'INFRA', 'password' => 'Operator@12345'],
            ['name' => 'Pimpinan Dinas (Demo)', 'email' => 'pimpinan@simonev.test', 'role' => 'pimpinan', 'jabatan' => 'Kepala Dinas', 'bidang' => null, 'password' => 'Pimpinan@12345'],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(['email' => $a['email']], [
                'name' => $a['name'],
                'role' => $a['role'],
                'jabatan' => $a['jabatan'],
                'bidang_id' => $a['bidang'] ? $bidang[$a['bidang']] : null,
                'is_active' => true,
                'password' => $a['password'],
            ]);
        }
    }
}
