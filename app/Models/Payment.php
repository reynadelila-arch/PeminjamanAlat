<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'rental_id',
        'payment_method',
        'payment_channel',
        'amount',
        'payment_type',
        'status',
        'payment_date',
        'midtrans_qr_string',
        'bank_name',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_snap_token',
        'midtrans_payment_url',
        'expired_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'payment_date' => 'date',
        'expired_at'   => 'datetime',
    ];

    protected $attributes = [
        'status' => 'unpaid',
    ];

    /* ========================
     |  RELATIONSHIPS
     | ========================
     */

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    /* ========================
     |  QUERY SCOPES
     | ========================
     */

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('status', 'unpaid');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'expired');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /* ========================
     |  HELPERS
     | ========================
     */

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isUnpaid(): bool
    {
        return $this->status === 'unpaid';
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function isMidtrans(): bool
    {
        return !is_null($this->midtrans_order_id);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'paid'    => '✅ Lunas',
            'unpaid'  => '⏳ Belum Dibayar',
            'failed'  => '❌ Gagal',
            'expired' => '⌛ Kadaluarsa',
            default   => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'paid'    => 'bg-green-100 text-green-700',
            'unpaid'  => 'bg-yellow-100 text-yellow-700',
            'failed'  => 'bg-red-100 text-red-700',
            'expired' => 'bg-gray-100 text-gray-700',
            default   => 'bg-gray-100 text-gray-700',
        };
    }
}