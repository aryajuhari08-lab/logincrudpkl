<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    const EMAIL_UTAMA = 'aryajhr@gmail.com';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return strtolower($this->email) === self::EMAIL_UTAMA;
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->is_admin;
    }
}