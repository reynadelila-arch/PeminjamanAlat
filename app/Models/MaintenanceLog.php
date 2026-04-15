<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'tool_id',
        'description',
        'cost',
        'maintenance_date',
        'next_schedule',
    ];

    // RELASI: maintenance milik satu alat
    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }
}
