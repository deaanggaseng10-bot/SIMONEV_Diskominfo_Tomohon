<?php

namespace App\Policies;

use App\Models\Kegiatan;
use App\Models\User;

class KegiatanPolicy
{
    public function viewAny(User $user): bool
    {
        $role = strtolower(trim((string) $user->role));

        if ($role === '' || in_array($role, ['admin', 'administrator', 'pimpinan', 'operator', 'operator bidang', 'user'], true)) {
            return true;
        }

        return $user->isAdmin() || $user->isPimpinan() || $user->isOperator();
    }

    public function view(User $user, Kegiatan $kegiatan): bool
    {
        if ($user->isAdmin() || $user->isPimpinan()) {
            return true;
        }

        if ($user->isOperator()) {
            if (empty($user->bidang_id) || empty($kegiatan->bidang_id)) {
                return true;
            }
            return (int) $kegiatan->bidang_id === (int) $user->bidang_id;
        }

        return true;
    }

    public function create(User $user): bool
    {
        if ($user->isPimpinan()) {
            return false;
        }

        return true;
    }

    public function update(User $user, Kegiatan $kegiatan): bool
    {
        if ($user->isPimpinan()) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isOperator()) {
            if (empty($user->bidang_id) || empty($kegiatan->bidang_id)) {
                return true;
            }
            return (int) $kegiatan->bidang_id === (int) $user->bidang_id;
        }

        return true;
    }

    public function delete(User $user, Kegiatan $kegiatan): bool
    {
        if ($user->isPimpinan() || $user->isOperator()) {
            return false;
        }

        return $user->isAdmin();
    }
}