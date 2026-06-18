<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    protected $fillable = [
        'agri_entity_id',
        'type',
        'condition',
        'symptoms',
        'action_taken',
        'product_used',
        'dosage',
        'unit',
        'severity',
        'record_date',
        'next_action_date',
        'notes'
    ];

    /**
     * Primary relationship (your current one)
     */
    public function entity()
    {
        return $this->belongsTo(AgriEntity::class, 'agri_entity_id');
    }

    /**
     * ALIAS for dashboard compatibility (IMPORTANT FIX)
     */
    public function agriEntity()
    {
        return $this->belongsTo(AgriEntity::class, 'agri_entity_id');
    }
}