<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumentasiKegiatan extends Model
{
    protected $table = 'dokumentasi_kegiatan';

    protected $fillable = ['kegiatan_id', 'user_id', 'judul', 'keterangan', 'path', 'nama_asli', 'mime', 'ukuran'];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getIsGambarAttribute(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function getIsPdfAttribute(): bool
    {
        return $this->mime === 'application/pdf';
    }

    public function getUkuranTeksAttribute(): string
    {
        $b = (int) $this->ukuran;
        if ($b >= 1048576) {
            return number_format($b / 1048576, 1, ',', '.').' MB';
        }

        return number_format(max(1, $b / 1024), 0, ',', '.').' KB';
    }

    public function getIkonAttribute(): string
    {
        return match (true) {
            $this->is_gambar => 'bi-file-earmark-image',
            $this->is_pdf => 'bi-file-earmark-pdf',
            str_contains($this->mime, 'word') => 'bi-file-earmark-word',
            str_contains($this->mime, 'sheet'), str_contains($this->mime, 'excel') => 'bi-file-earmark-excel',
            str_contains($this->mime, 'presentation'), str_contains($this->mime, 'powerpoint') => 'bi-file-earmark-ppt',
            default => 'bi-file-earmark',
        };
    }
}
