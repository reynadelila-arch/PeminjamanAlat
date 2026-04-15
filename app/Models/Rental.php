<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tool_id',
        'quantity',
        'rent_type',
        'start_date',
        'end_date',
        'return_date',
        'reason',
        'approval_status',
        'status',
        'total_cost',
        'fine',
        'approved_by',
        'identity_file',
        'self_photo',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'return_date'=> 'date',
        'total_cost' => 'decimal:2',
        'fine'       => 'decimal:2',
    ];

    // =====================
    // RELATIONS
    // =====================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function toolPhotos()
    {
        return $this->hasMany(ToolPhoto::class);
    }

    // ✅ TAMBAHAN: Relasi ke Payment
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // =====================
    // PAYMENT HELPERS
    // =====================

    /**
     * Apakah rental ini butuh pembayaran
     */
    public function requiresPayment(): bool
    {
        return $this->rent_type === 'sewa' && $this->total_cost > 0;
    }

    /**
     * Apakah sudah ada pembayaran yang lunas
     */
    public function isPaid(): bool
    {
        return $this->payments()->where('status', 'paid')->exists();
    }

    /**
     * Ambil payment aktif (unpaid atau paid)
     */
    public function activePayment()
    {
        return $this->payments()->whereIn('status', ['unpaid', 'paid'])->latest()->first();
    }

    /**
     * Apakah bisa melakukan pembayaran
     * (approval sudah approved, tipe sewa, belum paid)
     */
    public function canPay(): bool
    {
        return $this->approval_status === 'approved'
            && $this->rent_type === 'sewa'
            && !$this->isPaid();
    }

    // =====================
    // PHOTO HELPERS
    // =====================

    public function hasCompletePhotos(): bool
    {
        $before = $this->toolPhotos()->where('type', 'before')->exists();
        $after  = $this->toolPhotos()->where('type', 'after')->exists();
        return $before && $after;
    }

    public function hasBeforePhoto(): bool
    {
        return $this->toolPhotos()->where('type', 'before')->exists();
    }

    public function hasAfterPhoto(): bool
    {
        return $this->toolPhotos()->where('type', 'after')->exists();
    }

    // =====================
    // SCOPES
    // =====================

    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('approval_status', 'rejected');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
    }

    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    // =====================
    // STATUS HELPERS
    // =====================

    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isReturned(): bool
    {
        return $this->status === 'returned';
    }

    public function isLate(): bool
    {
        return $this->status === 'late';
    }

    public function checkIfLate(): bool
    {
        if (!$this->return_date && Carbon::now()->gt($this->end_date)) {
            $this->update(['status' => 'late']);
            return true;
        }
        return false;
    }

    public function calculateFine()
    {
        if ($this->isLate() && !$this->return_date) {
            $lateDays   = Carbon::now()->diffInDays($this->end_date);
            $fineAmount = ($this->total_cost * 0.1) * $lateDays;
            $this->update(['fine' => $fineAmount]);
            return $fineAmount;
        }
        return 0;
    }

    // =====================
    // STATUS BADGES
    // =====================

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'pending'                 => 'bg-yellow-100 text-yellow-800',
            'approved'                => 'bg-green-100 text-green-800',
            'rejected'                => 'bg-red-100 text-red-800',
            'active'                  => 'bg-blue-100 text-blue-800',
            'returned'                => 'bg-green-100 text-green-800',
            'late'                    => 'bg-red-100 text-red-800',
            'waiting_photo_approval'  => 'bg-purple-100 text-purple-800',
            'waiting_return_approval' => 'bg-orange-100 text-orange-800',
        ];

        return $badges[$this->approval_status] ?? $badges[$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getStatusTextAttribute(): string
    {
        $texts = [
            'pending'                 => 'Menunggu Persetujuan',
            'approved'                => 'Disetujui',
            'rejected'                => 'Ditolak',
            'active'                  => 'Sedang Dipinjam',
            'returned'                => 'Sudah Dikembalikan',
            'late'                    => 'Terlambat',
            'waiting_photo_approval'  => 'Menunggu Foto Sebelum',
            'waiting_return_approval' => 'Menunggu Persetujuan Pengembalian',
        ];

        return $texts[$this->approval_status] ?? $texts[$this->status] ?? 'Unknown';
    }
}