<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Auditable;
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'is_active', 'must_change_password', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
        'role' => UserRole::class,
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SuperAdmin;
    }

    public function isEditor(): bool
    {
        return $this->role === UserRole::Editor;
    }

    public function isSales(): bool
    {
        return $this->role === UserRole::Sales;
    }

    public function canManageContent(): bool
    {
        return in_array($this->role, [UserRole::SuperAdmin, UserRole::Editor], true);
    }

    public function canManageMessages(): bool
    {
        return in_array($this->role, [UserRole::SuperAdmin, UserRole::Sales], true);
    }
}
