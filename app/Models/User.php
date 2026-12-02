<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bidang_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    private function normalizedRole(): string
    {
        return strtolower(trim((string) $this->role));
    }

    public function isAdmin(): bool
    {
        $role = $this->normalizedRole();
        return in_array($role, ['admin', 'administrator', 'superadmin'], true)
            || strtolower(trim((string) $this->email)) === 'admin.simonev@tomohon.go.id';
    }

    public function isPimpinan(): bool
    {
        $role = $this->normalizedRole();
        return in_array($role, ['pimpinan', 'kadis', 'kepala dinas', 'sekretaris'], true)
            || strtolower(trim((string) $this->email)) === 'pimpinan.simonev@tomohon.go.id';
    }

    public function isOperator(): bool
    {
        if ($this->isAdmin() || $this->isPimpinan()) {
            return false;
        }

        $role = $this->normalizedRole();
        return $role === '' || str_contains($role, 'operator') || $role === 'user';
    }

    public function getRoleLabelAttribute(): string
    {
        if ($this->isAdmin()) {
            return 'Administrator';
        }

        if ($this->isPimpinan()) {
            return 'Pimpinan';
        }

        return 'Operator Bidang';
    }
}