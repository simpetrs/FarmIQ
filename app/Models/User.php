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
        'active_farm_id',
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

    /* =========================
        ROLE HELPERS
    ========================= */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFarmer(): bool
    {
        return $this->role === 'farmer';
    }

    /* =========================
        FARM RELATION
    ========================= */

    public function farm()
    {
        return $this->belongsTo(Farm::class, 'active_farm_id');
    }

    /* Optional: if later you allow multiple farms per user */
    public function farms()
    {
        return $this->hasMany(Farm::class);
    }
}