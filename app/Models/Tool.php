<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $fillable = [
        'user_id', // 🔥 TAMBAHAN
        'category_id',
        'name',
        'code',
        'condition',
        'status',
        'stock_available',
        'stock_total',
        'rental_price',
        'description',
        'photo'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    // 🔥 TAMBAHAN RELASI KE ADMIN
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
