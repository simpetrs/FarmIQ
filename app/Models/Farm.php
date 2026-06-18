<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Core Models
use App\Models\User;
use App\Models\Unit;
use App\Models\Activity;
use App\Models\AgriEntity;
use App\Models\HealthRecord;
use App\Models\Input;
use App\Models\Sale;
use App\Models\Delivery;
use App\Models\Expense;

class Farm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'location',
        'type',
        'size',
        'unit_measure',
        'status',
        'description'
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
    | CORE FARM MODULES
    |-----------------------------
    */

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function entities()
    {
        return $this->hasMany(AgriEntity::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function inputs()
    {
        return $this->hasMany(Input::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /*
    |-----------------------------
    | NEW MODULES (SYSTEM EXPANSION)
    |-----------------------------
    */

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /*
    |-----------------------------
    | BUSINESS ALERTS ENGINE
    |-----------------------------
    */
    public function getAlertsAttribute()
    {
        $alerts = [];

        $units = $this->relationLoaded('units')
            ? $this->units
            : $this->units()->get();

        foreach ($units as $unit) {

            // Low stock warning
            if (!is_null($unit->quantity) && $unit->quantity < 10) {
                $alerts[] = "Low stock in {$unit->name}";
            }

            // Overdue unit cycle warning
            if ($unit->expected_end_date && now()->gt($unit->expected_end_date)) {
                $alerts[] = "{$unit->name} is overdue";
            }
        }

        return $alerts;
    }

    /*
    |-----------------------------
    | SCOPE: ACTIVE FARMS
    |-----------------------------
    */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /*
    |-----------------------------
    | OPTIONAL: FARM METRICS (useful later dashboards)
    |-----------------------------
    */

    public function getTotalSalesAttribute()
    {
        return $this->sales()->sum('total_amount');
    }

    public function getTotalExpensesAttribute()
    {
        return $this->expenses()->sum('amount');
    }

    public function getNetProfitAttribute()
    {
        return $this->total_sales - $this->total_expenses;
    }
}