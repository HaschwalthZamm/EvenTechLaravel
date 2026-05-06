<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: event yang dibuat oleh user (admin)
    public function eventsCreated()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    // Relasi: event yang diikuti user
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Cek apakah user admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}