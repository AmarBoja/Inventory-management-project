<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = ['emri', 'mbiemri', 'email', 'pozita'];

    public function inventories()
{
    return $this->hasMany(
        \App\Models\Assignment::class,
        \App\Models\Assignment::class,
        'staff_id',
        'id',
        'id',
        'inventory_id',
    
    );
}

public function assignments()
{
    return $this->hasMany(\App\Models\Assignment::class, 'staff_id');
}


}
