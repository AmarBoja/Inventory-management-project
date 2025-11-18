<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'brand',
        'serial_no',
        'status_id',
        'quantity',
    ];

    public function assignments()
{
    return $this->hasMany(\App\Models\Assignment::class, 'inventory_id');
}


    public function status() {
        return $this->belongsTo(Status::class);
    }

    public function assignedCount() {
        return $this->assignments()->whereNull('end_date')->count();
    }

    public function availableCount() {
        return $this->quantity - $this->assignedCount();
    }
}
