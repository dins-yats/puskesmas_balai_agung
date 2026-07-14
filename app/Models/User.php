<?php

// ============================================================
// COPY ISI INI KE: app/Models/User.php
// Tambahkan HasRoles trait dari Spatie
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <-- TAMBAHKAN INI

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <-- TAMBAHKAN HasRoles DI SINI

    protected $fillable = [
        'name',
        'email',
        'password',
        'division_id', // <-- TAMBAHKAN INI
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
        ];
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
