<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('bidangs')) {
            Schema::create('bidangs', function (Blueprint $table) {
                $table->id();
                $table->string('nama')->unique();
                $table->string('kode')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'role')) {
                    $table->string('role')->default('admin')->after('email');
                }
                if (!Schema::hasColumn('users', 'bidang_id')) {
                    $table->unsignedBigInteger('bidang_id')->nullable()->after('role');
                }
            });
        }

        $kegiatanTable = Schema::hasTable('kegiatan') ? 'kegiatan' : (Schema::hasTable('kegiatans') ? 'kegiatans' : 'kegiatan');
        if (Schema::hasTable($kegiatanTable)) {
            Schema::table($kegiatanTable, function (Blueprint $table) use ($kegiatanTable) {
                if (!Schema::hasColumn($kegiatanTable, 'bidang_id')) {
                    $table->unsignedBigInteger('bidang_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn($kegiatanTable, 'kode_sub_kegiatan')) {
                    $table->string('kode_sub_kegiatan')->nullable()->after('kode');
                }
                if (!Schema::hasColumn($kegiatanTable, 'program')) {
                    $table->string('program')->nullable()->after('nama_kegiatan');
                }
                if (!Schema::hasColumn($kegiatanTable, 'satuan')) {
                    $table->string('satuan')->nullable()->after('anggaran');
                }
                if (!Schema::hasColumn($kegiatanTable, 'target_volume')) {
                    $table->decimal('target_volume', 12, 2)->nullable()->after('satuan');
                }
                if (!Schema::hasColumn($kegiatanTable, 'sumber_dana')) {
                    $table->string('sumber_dana')->nullable()->after('target_volume');
                }
                if (!Schema::hasColumn($kegiatanTable, 'tahun_anggaran')) {
                    $table->year('tahun_anggaran')->default(2026)->after('sumber_dana');
                }
                if (!Schema::hasColumn($kegiatanTable, 'penanggung_jawab')) {
                    $table->string('penanggung_jawab')->nullable()->after('tahun_anggaran');
                }
                if (!Schema::hasColumn($kegiatanTable, 'tanggal_mulai')) {
                    $table->date('tanggal_mulai')->nullable()->after('penanggung_jawab');
                }
                if (!Schema::hasColumn($kegiatanTable, 'tanggal_selesai')) {
                    $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
                }
            });
        }

        $targetTable = Schema::hasTable('targets') ? 'targets' : (Schema::hasTable('target') ? 'target' : 'targets');
        if (Schema::hasTable($targetTable)) {
            Schema::table($targetTable, function (Blueprint $table) use ($targetTable) {
                if (!Schema::hasColumn($targetTable, 'kegiatan_id')) {
                    $table->unsignedBigInteger('kegiatan_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn($targetTable, 'uraian_target')) {
                    $table->string('uraian_target')->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'satuan')) {
                    $table->string('satuan')->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'target_volume')) {
                    $table->decimal('target_volume', 12, 2)->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'tw1')) {
                    $table->decimal('tw1', 12, 2)->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'tw2')) {
                    $table->decimal('tw2', 12, 2)->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'tw3')) {
                    $table->decimal('tw3', 12, 2)->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'tw4')) {
                    $table->decimal('tw4', 12, 2)->nullable();
                }
                if (!Schema::hasColumn($targetTable, 'status')) {
                    $table->string('status')->default('Aktif');
                }
            });
        }

        if (Schema::hasTable('progres')) {
            Schema::table('progres', function (Blueprint $table) {
                if (!Schema::hasColumn('progres', 'realisasi_volume')) {
                    $table->decimal('realisasi_volume', 12, 2)->nullable();
                }
                if (!Schema::hasColumn('progres', 'progres')) {
                    $table->decimal('progres', 8, 2)->default(0);
                }
                if (!Schema::hasColumn('progres', 'tanggal')) {
                    $table->date('tanggal')->nullable();
                }
                if (!Schema::hasColumn('progres', 'keterangan')) {
                    $table->text('keterangan')->nullable();
                }
            });
        }

        if (!Schema::hasTable('realisasis')) {
            Schema::create('realisasis', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kegiatan_id');
                $table->decimal('nilai_realisasi', 16, 2)->default(0);
                $table->decimal('realisasi_volume', 12, 2)->nullable();
                $table->date('tanggal')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Aman dibiarkan agar data historis tidak terhapus saat rollback parsial
    }
};