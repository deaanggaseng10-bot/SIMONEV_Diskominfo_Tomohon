<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresKegiatan extends Model
{
    protected $table = 'progres_kegiatan';

    protected $fillable = ['kegiatan_id', 'user_id', 'tanggal', 'persentase', 'catatan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d', 'persentase' => 'integer'];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
