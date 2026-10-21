<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_ADMIN = 'administrator';
    public const ROLE_OPERATOR = 'operator';
    public const ROLE_PIMPINAN = 'pimpinan';

    public const ROLES = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_OPERATOR => 'Operator Bidang',
        self::ROLE_PIMPINAN => 'Pimpinan',
    ];

    protected $fillable = [
        'name', 'email', 'nip', 'jabatan', 'telepon', 'role', 'bidang_id', 'is_active', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOperator(): bool
    {
        return $this->role === self::ROLE_OPERATOR;
    }

    public function isPimpinan(): bool
    {
        return $this->role === self::ROLE_PIMPINAN;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->name));
        $huruf = mb_substr($kata[0] ?? '', 0, 1);
        if (isset($kata[1])) {
            $huruf .= mb_substr($kata[1], 0, 1);
        }

        return mb_strtoupper($huruf);
    }

    /** Boleh melihat kegiatan ini? (Operator hanya bidangnya sendiri) */
    public function canAccess(Kegiatan $kegiatan): bool
    {
        if ($this->isAdmin() || $this->isPimpinan()) {
            return true;
        }

        return $this->isOperator() && $this->bidang_id !== null && $this->bidang_id === $kegiatan->bidang_id;
    }

    /** Boleh mengubah data kegiatan ini? (Pimpinan hanya melihat) */
    public function canManage(Kegiatan $kegiatan): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->isOperator() && $this->bidang_id !== null && $this->bidang_id === $kegiatan->bidang_id;
    }

    /** Pengguna aktif yang perlu mendapat pemberitahuan monitoring (admin + pimpinan). */
    public function scopePemantau(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereIn('role', [self::ROLE_ADMIN, self::ROLE_PIMPINAN]);
    }
}
