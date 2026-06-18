<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Related Models
use App\Models\Inventory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact',
        'email',
        'location',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    /*
    |--------------------------------------------------------------------------
    | BUSINESS HELPERS
    |--------------------------------------------------------------------------
    */

    public function getIsActiveAttribute()
    {
        return strtolower($this->status) === 'active';
    }

    public function getInventoryCountAttribute()
    {
        return $this->inventories()->count();
    }

    public function getTotalInventoryValueAttribute()
    {
        return $this->inventories()
            ->get()
            ->sum(function ($inventory) {
                return $inventory->quantity * $inventory->unit_price;
            });
    }

    public function getHasInventoryAttribute()
    {
        return $this->inventories()->exists();
    }
}