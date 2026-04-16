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
        'jabatan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->jabatan === 'admin';
    }

    public function isPemilik(): bool
    {
        return $this->jabatan === 'pemilik';
    }

    public function isApoteker(): bool
    {
        return $this->jabatan === 'apoteker';
    }

    public function isKasir(): bool
    {
        return $this->jabatan === 'kasir';
    }

    public function hasAccess(array $roles): bool
    {
        return in_array($this->jabatan, $roles);
    }
}
