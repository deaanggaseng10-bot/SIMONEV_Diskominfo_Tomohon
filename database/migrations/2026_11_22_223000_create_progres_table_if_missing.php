<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('progres')) {
            Schema::create('progres', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kegiatan_id');
                $table->decimal('realisasi_volume', 12, 2)->nullable();
                $table->decimal('progres', 8, 2)->default(0);
                $table->date('tanggal')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Biarkan aman
    }
};