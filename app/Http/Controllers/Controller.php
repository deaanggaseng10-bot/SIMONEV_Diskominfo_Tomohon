<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

abstract class Controller
{
    protected function user(): User
    {
        return auth()->user();
    }

    /** Ambil kegiatan dan pastikan user boleh MENGELOLA-nya (admin / operator bidang yang sama). */
    protected function kegiatanBisaDikelola(int|string $id): Kegiatan
    {
        $kegiatan = Kegiatan::findOrFail($id);
        abort_unless($this->user()->canManage($kegiatan), 403, 'Anda tidak berhak mengubah data kegiatan ini.');

        return $kegiatan;
    }

    /** Pastikan user boleh MELIHAT kegiatan. */
    protected function pastikanBisaLihat(Kegiatan $kegiatan): void
    {
        abort_unless($this->user()->canAccess($kegiatan), 403, 'Anda tidak berhak melihat kegiatan ini.');
    }

    /** Pastikan user boleh MENGELOLA kegiatan. */
    protected function pastikanBisaKelola(Kegiatan $kegiatan): void
    {
        abort_unless($this->user()->canManage($kegiatan), 403, 'Anda tidak berhak mengubah data kegiatan ini.');
    }

    /** Daftar kegiatan untuk dropdown: yang boleh dikelola user. */
    protected function pilihanKegiatan(): Collection
    {
        return Kegiatan::manageableBy($this->user())->orderBy('kode')->get(['id', 'kode', 'nama', 'bidang_id']);
    }

    /** Daftar kegiatan untuk filter: yang boleh dilihat user. */
    protected function filterKegiatan(): Collection
    {
        return Kegiatan::visibleTo($this->user())->orderBy('kode')->get(['id', 'kode', 'nama']);
    }
}
