<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $fillable = ['user_id', 'judul', 'pesan', 'url', 'ikon', 'dibaca_at'];

    protected function casts(): array
    {
        return ['dibaca_at' => 'datetime'];
    }

    /**
     * Kirim notifikasi ke banyak pengguna sekaligus.
     *
     * @param  iterable<int>  $userIds
     */
    public static function kirim(iterable $userIds, string $judul, ?string $pesan = null, ?string $url = null, string $ikon = 'bell'): void
    {
        $now = now();
        $baris = [];
        foreach ($userIds as $id) {
            $baris[] = [
                'user_id' => $id,
                'judul' => $judul,
                'pesan' => $pesan,
                'url' => $url,
                'ikon' => $ikon,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        if ($baris) {
            static::insert($baris);
        }
    }

    /** Notifikasi untuk admin + pimpinan, kecuali pelaku aksi. */
    public static function kePemantau(string $judul, ?string $pesan, ?string $url, string $ikon = 'bell'): void
    {
        $ids = User::pemantau()->where('id', '!=', auth()->id())->pluck('id');
        static::kirim($ids, $judul, $pesan, $url, $ikon);
    }

    /** Notifikasi untuk operator pada suatu bidang, kecuali pelaku aksi. */
    public static function keBidang(int $bidangId, string $judul, ?string $pesan, ?string $url, string $ikon = 'bell'): void
    {
        $ids = User::where('is_active', true)
            ->where('role', User::ROLE_OPERATOR)
            ->where('bidang_id', $bidangId)
            ->where('id', '!=', auth()->id())
            ->pluck('id');
        static::kirim($ids, $judul, $pesan, $url, $ikon);
    }
}
