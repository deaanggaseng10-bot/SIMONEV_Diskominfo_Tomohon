<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    protected $table = 'bidangs';

    protected $fillable = ['nama', 'kode'];

    public const RESMI = [
        'Sekretariat',
        'Layanan Informasi Publik, Hubungan Media & Statistik',
        'Penyelenggaraan e-Government',
        'Penyelenggaraan Informatika & Persandian',
    ];

    public static function syncResmi(): void
    {
        foreach (self::RESMI as $index => $nama) {
            static::updateOrCreate(
                ['nama' => $nama],
                ['kode' => 'BDG-0' . ($index + 1)]
            );
        }
    }

    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'bidang_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'bidang_id');
    }
}