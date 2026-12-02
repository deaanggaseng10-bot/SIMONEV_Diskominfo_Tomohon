<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresKegiatan extends Model
{
    use HasFactory;

    protected $table = 'progres_kegiatan'; // Sesuaikan jika nama tabelnya beda
    protected $guarded = ['id'];

    // Relasi ke Kegiatan
    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    // Relasi ke User / Pelapor (yang dicari controller)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}