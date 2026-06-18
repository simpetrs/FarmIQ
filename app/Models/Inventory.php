<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Related Models
use App\Models\Supplier;
use App\Models\Delivery;
use App\Models\Sale;
use App\Models\Expense;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'quantity',
        'unit',
        'unit_price',
        'minimum_stock',
        'expiry_date',
        'supplier_id',
        'status',
        'description'
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /*
    |--------------------------------------------------------------------------
    | STOCK HELPERS
    |--------------------------------------------------------------------------
    */

    public function isLowStock(): bool
    {
        return $this->quantity <= ($this->minimum_stock ?? 0);
    }

    public function isOutOfStock(): bool
    {
        return $this->quantity <= 0;
    }

    public function stockValue(): float
    {
        return (float) ($this->quantity * $this->unit_price);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS ATTRIBUTES
    |--------------------------------------------------------------------------
    */

    public function getIsActiveAttribute()
    {
        return $this->status === 'active';
    }

    public function getHasDeliveriesAttribute()
    {
        return $this->deliveries()->exists();
    }

    public function getDeliveryCountAttribute()
    {
        return $this->deliveries()->count();
    }

    public function getTotalSalesAttribute()
    {
        return $this->sales()->sum('total_amount');
    }

    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    public function getNetValueAttribute()
    {
        return $this->total_sales - $this->total_expenses;
    }

    /*
    |--------------------------------------------------------------------------
    | ALERT SYSTEM (SMART STOCK MONITORING)
    |--------------------------------------------------------------------------
    */

    public function getAlertsAttribute()
    {
        $alerts = [];

        if ($this->isOutOfStock()) {
            $alerts[] = "{$this->name} is out of stock";
        }

        if ($this->isLowStock()) {
            $alerts[] = "{$this->name} is low on stock";
        }

        if ($this->expiry_date && now()->gt($this->expiry_date)) {
            $alerts[] = "{$this->name} has expired";
        }

        return $alerts;
    }
}