<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->unsignedTinyInteger('persentase');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['kegiatan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_kegiatan');
    }
};
