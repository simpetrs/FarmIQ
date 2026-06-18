<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Relations
use App\Models\Farm;
use App\Models\Unit;
use App\Models\Activity;
use App\Models\Inventory;
use App\Models\Supplier;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'unit_id',
        'activity_id',
        'inventory_id',
        'supplier_id',
        'title',
        'category',
        'amount',
        'expense_date',
        'payment_method',
        'status',
        'description'
    ];

    protected $casts = [
        'expense_date' => 'date',
    ];

    // RELATIONSHIPS
    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // HELPERS
    public function getIsPaidAttribute()
    {
        return $this->status === 'paid';
    }

    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0);
    }
}