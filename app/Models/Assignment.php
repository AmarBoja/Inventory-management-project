<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'inventory_id',
        'start_date',
        'end_date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
