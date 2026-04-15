<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToolPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'rental_id',
        'type',
        'photo',
        'description', // ✅ TAMBAH
    ];

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }
}
