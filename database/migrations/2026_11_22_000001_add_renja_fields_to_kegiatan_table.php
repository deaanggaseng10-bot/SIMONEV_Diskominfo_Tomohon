<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = Schema::hasTable('kegiatan') ? 'kegiatan' : 'kegiatans';

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            if (!Schema::hasColumn($tableName, 'kode_sub_kegiatan')) {
                $table->string('kode_sub_kegiatan')->nullable()->after('kode');
            }
            if (!Schema::hasColumn($tableName, 'program')) {
                $table->string('program')->nullable()->after('nama_kegiatan');
            }
            if (!Schema::hasColumn($tableName, 'satuan')) {
                $table->string('satuan')->nullable()->after('anggaran');
            }
            if (!Schema::hasColumn($tableName, 'target_volume')) {
                $table->string('target_volume')->nullable()->after('satuan');
            }
            if (!Schema::hasColumn($tableName, 'sumber_dana')) {
                $table->string('sumber_dana')->nullable()->after('target_volume');
            }
            if (!Schema::hasColumn($tableName, 'tahun_anggaran')) {
                $table->year('tahun_anggaran')->default(2026)->after('sumber_dana');
            }
            if (!Schema::hasColumn($tableName, 'penanggung_jawab')) {
                $table->string('penanggung_jawab')->nullable()->after('tahun_anggaran');
            }
            if (!Schema::hasColumn($tableName, 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable()->after('penanggung_jawab');
            }
            if (!Schema::hasColumn($tableName, 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }
        });
    }

    public function down(): void
    {
        $tableName = Schema::hasTable('kegiatan') ? 'kegiatan' : 'kegiatans';

        Schema::table($tableName, function (Blueprint $table) use ($tableName) {
            $columns = [
                'kode_sub_kegiatan',
                'program',
                'satuan',
                'target_volume',
                'sumber_dana',
                'tahun_anggaran',
                'penanggung_jawab',
                'tanggal_mulai',
                'tanggal_selesai',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn($tableName, $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};