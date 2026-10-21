<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluasiKegiatan extends Model
{
    protected $table = 'evaluasi_kegiatan';

    protected $fillable = ['kegiatan_id', 'user_id', 'periode', 'capaian', 'kategori', 'kendala', 'rekomendasi', 'tindak_lanjut'];

    protected function casts(): array
    {
        return ['capaian' => 'decimal:2'];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
