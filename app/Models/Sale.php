<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Related Models
use App\Models\Customer;
use App\Models\Farm;
use App\Models\Delivery;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'farm_id',
        'inventory_id',
        'product_name',
        'quantity',
        'unit_price',
        'total_amount',
        'sale_date',
        'payment_status',
        'notes'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO CALC (safety improvement)
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sale) {
            if (empty($sale->total_amount)) {
                $sale->total_amount = $sale->quantity * $sale->unit_price;
            }
        });

        static::updating(function ($sale) {
            $sale->total_amount = $sale->quantity * $sale->unit_price;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER ATTRIBUTES
    |--------------------------------------------------------------------------
    */

    public function getIsPaidAttribute()
    {
        return $this->payment_status === 'Paid';
    }

    public function getHasDeliveryAttribute()
    {
        return !is_null($this->delivery);
    }
}