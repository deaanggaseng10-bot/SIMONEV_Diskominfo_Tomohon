<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumentasi extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara eksplisit agar cocok (bentuk tunggal)
    protected $table = 'dokumentasi';

    protected $fillable = [
        'kegiatan_id',
        'judul',
        'path',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}