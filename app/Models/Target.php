<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Target extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function getTable()
    {
        if (!empty($this->table)) {
            return $this->table;
        }

        if (Schema::hasTable('targets')) {
            return 'targets';
        }

        if (Schema::hasTable('target')) {
            return 'target';
        }

        return 'targets';
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }
}