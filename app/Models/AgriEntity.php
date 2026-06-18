<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgriEntity extends Model
{
    protected $fillable = [
        'farm_id',
        'type',
        'name',
        'species',
        'variety',
        'date_acquired',
        'status',
        'notes'
    ];

    public function farm()
    {
        return $this->belongsTo(Farm::class);
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class, 'agri_entity_id');
    }

    public function growths()
    {
        return $this->hasMany(Growth::class, 'agri_entity_id');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class, 'agri_entity_id');
    }
}