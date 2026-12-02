<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Kegiatan extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'anggaran' => 'decimal:2',
        'target_volume' => 'decimal:2',
        'tahun_anggaran' => 'integer',
    ];

    public function getTable()
    {
        if (!empty($this->table)) {
            return $this->table;
        }

        return Schema::hasTable('kegiatan') ? 'kegiatan' : 'kegiatans';
    }

    public static function progresTableName(): ?string
    {
        foreach (['progres', 'progres_kegiatan', 'progres_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    public static function realisasiTableName(): ?string
    {
        foreach (['realisasis', 'realisasi', 'realisasi_kegiatan', 'realisasi_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    public static function targetTableName(): ?string
    {
        foreach (['targets', 'target', 'target_kegiatan', 'target_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }
        return null;
    }

    public function bidangRelasi()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function progresList()
    {
        return $this->hasMany(Progres::class, 'kegiatan_id');
    }

    public function realisasiList()
    {
        return $this->hasMany(Realisasi::class, 'kegiatan_id');
    }

    public function evaluasiList()
    {
        return $this->hasMany(Evaluasi::class, 'kegiatan_id');
    }

    public function getNamaBidangAttribute(): string
    {
        if ($this->relationLoaded('bidangRelasi') && $this->bidangRelasi) {
            return $this->bidangRelasi->nama;
        }
        if ($this->bidang_id && Schema::hasTable('bidangs')) {
            $b = Bidang::find($this->bidang_id);
            if ($b) {
                return $b->nama;
            }
        }
        return (string) ($this->bidang ?: 'Sekretariat');
    }

    public function getTargetVolumeEfektifAttribute(): ?float
    {
        if ($this->target_volume !== null && (float) $this->target_volume > 0) {
            return (float) $this->target_volume;
        }

        $targetTbl = self::targetTableName();
        if ($targetTbl) {
            $cols = Schema::getColumnListing($targetTbl);
            if (in_array('target_volume', $cols)) {
                $sumTarget = (float) DB::table($targetTbl)
                    ->where('kegiatan_id', $this->id)
                    ->sum('target_volume');
                if ($sumTarget > 0) {
                    return $sumTarget;
                }
            }
            if (in_array('nilai', $cols)) {
                $sumNilai = (float) DB::table($targetTbl)
                    ->where('kegiatan_id', $this->id)
                    ->sum('nilai');
                if ($sumNilai > 0) {
                    return $sumNilai;
                }
            }
        }

        return null;
    }

    public function getRealisasiVolumeEfektifAttribute(): ?float
    {
        $maxVol = 0.0;

        $progresTbl = self::progresTableName();
        if ($progresTbl && Schema::hasColumn($progresTbl, 'realisasi_volume')) {
            $v = (float) DB::table($progresTbl)
                ->where('kegiatan_id', $this->id)
                ->max('realisasi_volume');
            $maxVol = max($maxVol, $v);
        }

        $realisasiTbl = self::realisasiTableName();
        if ($realisasiTbl && Schema::hasColumn($realisasiTbl, 'realisasi_volume')) {
            $v = (float) DB::table($realisasiTbl)
                ->where('kegiatan_id', $this->id)
                ->max('realisasi_volume');
            $maxVol = max($maxVol, $v);
        }

        return $maxVol > 0 ? $maxVol : null;
    }

    public function getHasTargetDataAttribute(): bool
    {
        if ($this->target_volume !== null && (float) $this->target_volume > 0) {
            return true;
        }
        $targetTbl = self::targetTableName();
        if ($targetTbl) {
            return DB::table($targetTbl)
                ->where('kegiatan_id', $this->id)
                ->exists();
        }
        return false;
    }

    public function getHasProgresDataAttribute(): bool
    {
        $progresTbl = self::progresTableName();
        if ($progresTbl && DB::table($progresTbl)->where('kegiatan_id', $this->id)->exists()) {
            return true;
        }

        $realisasiTbl = self::realisasiTableName();
        if ($realisasiTbl && DB::table($realisasiTbl)->where('kegiatan_id', $this->id)->exists()) {
            return true;
        }

        return false;
    }

    public function getCapaianPersenAttribute(): ?float
    {
        $targetVol = $this->target_volume_efektif;
        $realisasiVol = $this->realisasi_volume_efektif;

        if ($targetVol !== null && $targetVol > 0 && $realisasiVol !== null) {
            return round(min(100, max(0, ($realisasiVol / $targetVol) * 100)), 2);
        }

        $progresTbl = self::progresTableName();
        if ($progresTbl) {
            $cols = Schema::getColumnListing($progresTbl);
            $progCol = in_array('progres', $cols) ? 'progres' : (in_array('persentase', $cols) ? 'persentase' : null);
            if ($progCol) {
                $maxProgres = (float) DB::table($progresTbl)
                    ->where('kegiatan_id', $this->id)
                    ->max($progCol);
                if ($maxProgres > 0) {
                    return round(min(100, max(0, $maxProgres)), 2);
                }
            }
        }

        if ($this->has_progres_data) {
            return 0.0;
        }

        return null;
    }

    public function getPaguNumericAttribute(): float
    {
        $raw = (string) ($this->anggaran ?? 0);
        $cleaned = preg_replace('/[^0-9.]/', '', $raw);
        return (float) ($cleaned !== '' ? $cleaned : 0);
    }

    public function getRealisasiAnggaranNumericAttribute(): float
    {
        $realisasiTbl = self::realisasiTableName();
        if (!$realisasiTbl) {
            return 0.0;
        }

        $cols = Schema::getColumnListing($realisasiTbl);
        $col = in_array('nilai_realisasi', $cols)
            ? 'nilai_realisasi'
            : (in_array('realisasi_anggaran', $cols) ? 'realisasi_anggaran' : (in_array('jumlah', $cols) ? 'jumlah' : null));

        if (!$col) {
            return 0.0;
        }

        return (float) DB::table($realisasiTbl)
            ->where('kegiatan_id', $this->id)
            ->sum($col);
    }

    public function getSerapanPersenAttribute(): float
    {
        $pagu = $this->pagu_numeric;
        if ($pagu <= 0) {
            return 0.0;
        }
        $realisasiRp = $this->realisasi_anggaran_numeric;
        if ($realisasiRp <= 0) {
            return 0.0;
        }
        return round(min(100, max(0, ($realisasiRp / $pagu) * 100)), 2);
    }

    public function getKategoriLabelAttribute(): string
    {
        if (!$this->has_target_data && !$this->has_progres_data) {
            return 'Belum dinilai';
        }

        $capaian = $this->capaian_persen ?? 0.0;

        if ($capaian >= 80) {
            return 'Baik';
        }
        if ($capaian >= 60) {
            return 'Cukup';
        }
        return 'Kurang';
    }

    public function getKategoriBadgeClassAttribute(): string
    {
        return match ($this->kategori_label) {
            'Baik' => 'bg-success text-white',
            'Cukup' => 'bg-warning text-dark',
            'Kurang' => 'bg-danger text-white',
            default => 'bg-secondary text-white',
        };
    }

    public function getIsTerlambatAttribute(): bool
    {
        if (!$this->tanggal_selesai) {
            return false;
        }
        $capaian = $this->capaian_persen ?? 0.0;
        if ($capaian >= 100 || strtolower((string) $this->status) === 'selesai') {
            return false;
        }
        return Carbon::today()->gt($this->tanggal_selesai->copy()->startOfDay());
    }
}