<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';

    protected $fillable = ['branch_id', 'role_id', 'name', 'email', 'status'];

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'locked_until' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /** Kolom password kita bernama password_hash, bukan password. */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    /** Tabel users tidak punya kolom remember_token, jadi fitur "ingat saya" dimatikan. */
    public function getRememberTokenName(): string
    {
        return '';
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role?->role_name, $roles, true);
    }
}
