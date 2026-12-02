<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('targets') && !Schema::hasTable('target')) {
            Schema::create('targets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('kegiatan_id')->nullable();
                $table->string('uraian_target')->nullable();
                $table->decimal('target_volume', 12, 2)->nullable();
                $table->decimal('nilai', 12, 2)->nullable();
                $table->string('satuan')->nullable();
                $table->decimal('tw1', 12, 2)->nullable();
                $table->decimal('tw2', 12, 2)->nullable();
                $table->decimal('tw3', 12, 2)->nullable();
                $table->decimal('tw4', 12, 2)->nullable();
                $table->string('status')->default('Aktif');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Biarkan aman
    }
};