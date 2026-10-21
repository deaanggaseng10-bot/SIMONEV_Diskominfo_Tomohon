<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    public const STATUS = [
        'belum_mulai' => ['Belum Mulai', 'secondary'],
        'berjalan' => ['Berjalan', 'info'],
        'selesai' => ['Selesai', 'success'],
        'tertunda' => ['Tertunda', 'warning'],
    ];

    protected $fillable = [
        'bidang_id', 'created_by', 'kode', 'nama', 'deskripsi', 'lokasi', 'penanggung_jawab',
        'tanggal_mulai', 'tanggal_selesai', 'anggaran', 'sumber_dana', 'status', 'persen_progres',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date:Y-m-d',
            'tanggal_selesai' => 'date:Y-m-d',
            'anggaran' => 'decimal:2',
            'persen_progres' => 'integer',
        ];
    }

    /* ---------- Relasi ---------- */

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function targets(): HasMany
    {
        return $this->hasMany(TargetKegiatan::class, 'kegiatan_id');
    }

    public function riwayatProgres(): HasMany
    {
        return $this->hasMany(ProgresKegiatan::class, 'kegiatan_id');
    }

    public function realisasi(): HasMany
    {
        return $this->hasMany(RealisasiKegiatan::class, 'kegiatan_id');
    }

    public function dokumentasi(): HasMany
    {
        return $this->hasMany(DokumentasiKegiatan::class, 'kegiatan_id');
    }

    public function evaluasi(): HasMany
    {
        return $this->hasMany(EvaluasiKegiatan::class, 'kegiatan_id');
    }

    /* ---------- Scope hak akses ---------- */

    /** Kegiatan yang boleh dilihat user (operator = bidangnya saja). */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isOperator()) {
            return $query->where('bidang_id', $user->bidang_id ?? 0);
        }

        return $query;
    }

    /** Kegiatan yang boleh dikelola user (pimpinan = tidak ada). */
    public function scopeManageableBy(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }
        if ($user->isOperator()) {
            return $query->where('bidang_id', $user->bidang_id ?? 0);
        }

        return $query->whereRaw('1 = 0');
    }

    /** Eager-load standar untuk menghitung capaian & serapan anggaran. */
    public function scopeDenganCapaian(Builder $query): Builder
    {
        return $query
            ->with(['targets' => fn ($q) => $q->withSum('realisasi as realisasi_total', 'nilai')])
            ->withSum('realisasi as serapan_total', 'anggaran');
    }

    /* ---------- Accessor ---------- */

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function getStatusWarnaAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'secondary';
    }

    public function getTerlambatAttribute(): bool
    {
        return $this->status !== 'selesai'
            && $this->tanggal_selesai !== null
            && $this->tanggal_selesai->lt(now()->startOfDay());
    }

    /** Persentase waktu yang sudah berjalan (0-100). */
    public function getPersenWaktuAttribute(): int
    {
        $mulai = $this->tanggal_mulai;
        $selesai = $this->tanggal_selesai;
        if (! $mulai || ! $selesai) {
            return 0;
        }
        $total = max(1, $mulai->diffInDays($selesai));
        $lewat = $mulai->diffInDays(now()->startOfDay(), false);

        return (int) max(0, min(100, round($lewat / $total * 100)));
    }

    /** Capaian rata-rata seluruh target (tiap indikator maks 100%). Null jika belum ada target. */
    public function getCapaianAttribute(): ?float
    {
        $targets = $this->targets;
        if ($targets->isEmpty()) {
            return null;
        }

        return round($targets->avg(fn ($t) => min(100, $t->persen)), 2);
    }

    public function getSerapanAttribute(): float
    {
        if (array_key_exists('serapan_total', $this->attributes)) {
            return (float) $this->attributes['serapan_total'];
        }

        return (float) $this->realisasi()->sum('anggaran');
    }

    public function getPersenSerapanAttribute(): float
    {
        $pagu = (float) $this->anggaran;

        return $pagu > 0 ? round($this->serapan / $pagu * 100, 2) : 0;
    }

    /* ---------- Logika bisnis ---------- */

    /**
     * Sinkronkan persen_progres & status dari riwayat progres terbaru.
     */
    public function sinkronkanProgres(): void
    {
        $terakhir = $this->riwayatProgres()->orderByDesc('tanggal')->orderByDesc('id')->first();
        $persen = $terakhir ? $terakhir->persentase : 0;

        $status = $this->status;
        if ($persen >= 100) {
            $status = 'selesai';
        } elseif ($persen > 0 && in_array($status, ['belum_mulai', 'selesai'], true)) {
            $status = 'berjalan';
        } elseif ($persen === 0 && in_array($status, ['berjalan', 'selesai'], true)) {
            $status = 'belum_mulai';
        }

        $this->update(['persen_progres' => $persen, 'status' => $status]);
    }
}
