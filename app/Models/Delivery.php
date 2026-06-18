<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'farm_id',
        'customer_id',
        'sale_id',
        'inventory_id',
        'unit_id',
        'delivery_code',
        'delivery_date',
        'status',
        'destination',
        'notes',
    ];

    // Relationships
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }
}