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

        return Schema::hasTable('evaluasis') ? 'evaluasis' : 'evaluasi_kegiatan';
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }
}