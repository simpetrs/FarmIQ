<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Related Models
use App\Models\Farm;
use App\Models\Unit;
use App\Models\User;
use App\Models\Expense;
use App\Models\AgriEntity;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'farm_id',
        'unit_id',
        'agri_entity_id',
        'user_id',
        'type',
        'category',
        'description',
        'status',
        'priority',
        'location',
        'assigned_to',
        'quantity',
        'unit_of_measure',
        'labor_cost',
        'material_cost',
        'total_cost',
        'activity_date',
        'start_date',
        'end_date',
        'completed_at',
        'duration_minutes',
        'reference_code',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    // ✅ FIXED RELATION (THIS WAS MISSING)
    public function agriEntity()
    {
        return $this->belongsTo(AgriEntity::class, 'agri_entity_id');
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS LOGIC
    |--------------------------------------------------------------------------
    */

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($activity) {
            $activity->total_cost =
                ($activity->labor_cost ?? 0) +
                ($activity->material_cost ?? 0);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    public function getAlertsAttribute()
    {
        $alerts = [];

        if (
            $this->activity_date &&
            now()->gt($this->activity_date) &&
            !$this->completed_at
        ) {
            $alerts[] = "{$this->type} activity is overdue";
        }

        if ($this->priority === 'urgent') {
            $alerts[] = "Urgent: {$this->type}";
        }

        return $alerts;
    }

    public function getIsCompletedAttribute()
    {
        return !is_null($this->completed_at);
    }

    public function getIsOverdueAttribute()
    {
        return $this->activity_date &&
            now()->gt($this->activity_date) &&
            !$this->completed_at;
    }
}