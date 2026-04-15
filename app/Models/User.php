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
        'role',           // super_admin | admin | user
        'phone',
        'identity_file',  // KTP / Kartu Pelajar / Kartu Mahasiswa
        'self_photo',     // Foto diri
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ================= RELATION ================= */

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function primaryAddress()
    {
        return $this->addresses()->first();
    }

    /* ================= ROLE CHECKER ================= */

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /* ================= PROFILE COMPLETENESS ================= */

    /**
     * Cek apakah data diri sudah lengkap (wajib sebelum bisa meminjam)
     */
    public function hasCompleteProfile(): bool
    {
        return !empty($this->identity_file) && !empty($this->self_photo);
    }
}