<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Related Models
use App\Models\Sale;
use App\Models\Delivery;
use App\Models\User;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'email',
        'location',
        'customer_type',
        'status',
        'notes'
    ];

    /*
    |-----------------------------
    | OWNER (USER)
    |-----------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |-----------------------------
    | SALES
    |-----------------------------
    */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /*
    |-----------------------------
    | DELIVERIES (NEW)
    |-----------------------------
    */
    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    /*
    |-----------------------------
    | BUSINESS LOGIC (OPTIONAL)
    |-----------------------------
    */

    public function getTotalSalesAmountAttribute()
    {
        return $this->sales()->sum('total_amount');
    }

    public function getDeliveryCountAttribute()
    {
        return $this->deliveries()->count();
    }

    public function getPendingDeliveriesAttribute()
    {
        return $this->deliveries()
            ->where('status', 'pending')
            ->count();
    }
}