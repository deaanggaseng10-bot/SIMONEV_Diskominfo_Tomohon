<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RealisasiKegiatan extends Model
{
    protected $table = 'realisasi_kegiatan';

    protected $fillable = ['kegiatan_id', 'target_id', 'user_id', 'tanggal', 'nilai', 'anggaran', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'nilai' => 'decimal:2',
            'anggaran' => 'decimal:2',
        ];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(TargetKegiatan::class, 'target_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
