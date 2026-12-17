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
        'username',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCashier(): bool
    {
        return $this->role === 'cashier';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function canViewStoreReports(): bool
    {
        return $this->isAdmin() || $this->isOwner();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'owner' => 'Store Owner',
            'admin' => 'Administrator',
            default => 'Cashier',
        };
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
