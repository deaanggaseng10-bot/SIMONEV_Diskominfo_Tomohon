<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SimonevDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        $userCols = Schema::getColumnListing('users');

        $bidangs = Schema::hasTable('bidangs')
            ? DB::table('bidangs')->select('id', 'nama')->get()
            : collect();

        $findBidangId = function (array $keywords) use ($bidangs): ?int {
            foreach ($bidangs as $b) {
                $nama = mb_strtolower((string) ($b->nama ?? ''));
                foreach ($keywords as $kw) {
                    if ($kw !== '' && str_contains($nama, mb_strtolower($kw))) {
                        return (int) $b->id;
                    }
                }
            }
            return null;
        };

        $sekretariatId = $findBidangId(['sekretariat']);
        $ikpId = $findBidangId(['informasi publik', 'hubungan media', 'statistik', 'ikp']);
        $egovId = $findBidangId(['e-government', 'egov', 'e government']);
        $infopersId = $findBidangId(['informatika', 'persandian', 'infopers']);

        $accounts = [
            [
                'name' => 'Administrator SIMONEV',
                'email' => 'admin@simonev.test',
                'username' => 'admin',
                'password' => 'Admin@12345',
                'role' => 'admin',
                'bidang_id' => null,
            ],
            [
                'name' => 'Operator Sekretariat',
                'email' => 'operator.sekretariat@simonev.test',
                'username' => 'operator.sekretariat',
                'password' => 'Operator@12345',
                'role' => 'operator',
                'bidang_id' => $sekretariatId,
            ],
            [
                'name' => 'Operator Layanan Informasi Publik, Hubungan Media & Statistik',
                'email' => 'operator.ikp@simonev.test',
                'username' => 'operator.ikp',
                'password' => 'Operator@12345',
                'role' => 'operator',
                'bidang_id' => $ikpId,
            ],
            [
                'name' => 'Operator Penyelenggaraan e-Government',
                'email' => 'operator.egov@simonev.test',
                'username' => 'operator.egov',
                'password' => 'Operator@12345',
                'role' => 'operator',
                'bidang_id' => $egovId,
            ],
            [
                'name' => 'Operator Penyelenggaraan Informatika & Persandian',
                'email' => 'operator.infopers@simonev.test',
                'username' => 'operator.infopers',
                'password' => 'Operator@12345',
                'role' => 'operator',
                'bidang_id' => $infopersId,
            ],
            [
                'name' => 'Pimpinan SIMONEV',
                'email' => 'pimpinan@simonev.test',
                'username' => 'pimpinan',
                'password' => 'Pimpinan@12345',
                'role' => 'pimpinan',
                'bidang_id' => null,
            ],
        ];

        $now = now();

        foreach ($accounts as $acc) {
            $hash = password_hash($acc['password'], PASSWORD_BCRYPT);

            $query = DB::table('users')->where('email', $acc['email']);
            if (in_array('username', $userCols, true)) {
                $query->orWhere('username', $acc['username']);
            }
            $existing = $query->first();

            $data = [
                'name' => $acc['name'],
                'email' => $acc['email'],
                'password' => $hash,
            ];

            if (in_array('username', $userCols, true)) {
                $data['username'] = $acc['username'];
            }
            if (in_array('role', $userCols, true)) {
                $data['role'] = $acc['role'];
            }
            if (in_array('bidang_id', $userCols, true)) {
                $data['bidang_id'] = $acc['bidang_id'];
            }
            if (in_array('status', $userCols, true)) {
                $data['status'] = 'aktif';
            }
            if (in_array('is_active', $userCols, true)) {
                $data['is_active'] = 1;
            }
            if (in_array('updated_at', $userCols, true)) {
                $data['updated_at'] = $now;
            }

            if ($existing) {
                DB::table('users')
                    ->where('id', $existing->id)
                    ->update($data);
            } else {
                if (in_array('created_at', $userCols, true)) {
                    $data['created_at'] = $now;
                }
                DB::table('users')->insert($data);
            }
        }
    }
}