<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Related Models
use App\Models\Farm;
use App\Models\Activity;
use App\Models\Delivery;
use App\Models\Expense;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'name',
        'type',
        'category',
        'location',
        'manager',
        'size',
        'unit_measure',
        'quantity',
        'start_date',
        'expected_end_date',
        'budget',
        'status',
        'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_end_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | CORE RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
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
    | ALERT SYSTEM
    |--------------------------------------------------------------------------
    */

    public function getAlertsAttribute()
    {
        $alerts = [];

        // Low stock warning
        if (!is_null($this->quantity) && $this->quantity < 10) {
            $alerts[] = "Low stock in {$this->name}";
        }

        // Overdue cycle warning
        if ($this->expected_end_date && now()->gt($this->expected_end_date)) {
            $alerts[] = "{$this->name} is overdue";
        }

        return $alerts;
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER ATTRIBUTES
    |--------------------------------------------------------------------------
    */

    public function getIsActiveAttribute()
    {
        return $this->status === 'Active';
    }

    public function getHasDeliveriesAttribute()
    {
        return $this->deliveries()->exists();
    }

    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    public function getTotalDeliveriesAttribute()
    {
        return $this->deliveries()->count();
    }
}