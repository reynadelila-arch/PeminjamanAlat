<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'description',
        'is_active',
        'max_uses',
        'used_count',
        'expires_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'expires_at' => 'date',
    ];

    /**
     * Cek apakah voucher valid dan bisa dipakai
     */
    public function isValid(): bool
    {
        if (!$this->is_active) return false;

        if ($this->expires_at && Carbon::today()->gt($this->expires_at)) return false;

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) return false;

        return true;
    }

    /**
     * Tambah used_count saat dipakai
     */
    public function markAsUsed(): void
    {
        $this->increment('used_count');
    }

    /**
     * Cari voucher berdasarkan kode (case-insensitive)
     */
    public static function findByCode(string $code): ?self
    {
        return static::whereRaw('LOWER(code) = ?', [strtolower(trim($code))])->first();
    }
}
