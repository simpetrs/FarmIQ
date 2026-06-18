<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Input extends Model
{
    protected $fillable = [
        'farm_id',
        'name',
        'type',
        'unit',
        'quantity',
        'unit_cost',
        'total_cost',
        'purchase_date',
        'supplier',
        'notes'
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }
}