<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Evaluasi extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getTable()
    {
        if (!empty($this->table)) {
            return $this->table;
        }

        foreach (['evaluasis', 'evaluasi_kegiatan', 'evaluasi_kegiatans'] as $tbl) {
            if (Schema::hasTable($tbl)) {
                return $tbl;
            }
        }

        return 'evaluasis';
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }
}