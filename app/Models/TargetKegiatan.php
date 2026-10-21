<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TargetKegiatan extends Model
{
    protected $table = 'target_kegiatan';

    protected $fillable = ['kegiatan_id', 'indikator', 'satuan', 'nilai_target', 'keterangan'];

    protected function casts(): array
    {
        return ['nilai_target' => 'decimal:2'];
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function realisasi(): HasMany
    {
        return $this->hasMany(RealisasiKegiatan::class, 'target_id');
    }

    /** Total realisasi (memakai withSum jika tersedia agar hemat query). */
    public function getTotalRealisasiAttribute(): float
    {
        if (array_key_exists('realisasi_total', $this->attributes)) {
            return (float) $this->attributes['realisasi_total'];
        }

        return (float) $this->realisasi()->sum('nilai');
    }

    public function getPersenAttribute(): float
    {
        $target = (float) $this->nilai_target;

        return $target > 0 ? round($this->total_realisasi / $target * 100, 2) : 0;
    }
}
