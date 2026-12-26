<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_hr']);
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isEmployee(): bool
    {
        return $this->role === 'employee';
    }

    public function canManage(): bool
    {
        return in_array($this->role, ['super_admin', 'admin_hr', 'manager']);
    }

    public function getRoleBadgeAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => '<span class="badge bg-danger text-white px-2.5 py-1 rounded-full text-xs font-semibold">Super Admin</span>',
            'admin_hr' => '<span class="badge bg-primary text-white px-2.5 py-1 rounded-full text-xs font-semibold">Admin HR</span>',
            'manager' => '<span class="badge bg-info text-white px-2.5 py-1 rounded-full text-xs font-semibold">Manager</span>',
            default => '<span class="badge bg-secondary text-white px-2.5 py-1 rounded-full text-xs font-semibold">Karyawan</span>',
        };
    }
}
