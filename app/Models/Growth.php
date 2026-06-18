<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Growth extends Model
{
    protected $fillable = [
        'agri_entity_id',
        'metric',
        'value',
        'unit',
        'growth_stage',
        'day_of_cycle',
        'temperature',
        'humidity',
        'notes',
        'record_date'
    ];

    /**
     * Growth → AgriEntity
     */
    public function agriEntity()
    {
        return $this->belongsTo(AgriEntity::class, 'agri_entity_id');
    }
}