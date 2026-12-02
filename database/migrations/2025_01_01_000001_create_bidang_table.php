<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama jika ada agar bersih
        Schema::dropIfExists('bidang');

        // Buat ulang tabel bidang
        Schema::create('bidang', function (Blueprint $table) {
            $table->id();
            $table->string('kode');
            $table->string('nama');
            $table->timestamps();
        });

        // Masukkan data bidang secara langsung ke database
        DB::table('bidang')->insert([
            ['id' => 1, 'kode' => 'APT', 'nama' => 'Aplikasi Informatika dan Persandian', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'kode' => 'INF', 'nama' => 'Infrastruktur TIK', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'kode' => 'IKP', 'nama' => 'Informasi dan Komunikasi Publik', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'kode' => 'SEK', 'nama' => 'Sekretariat', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bidang');
    }
};