<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    protected $fillable = [
        'code',
        'city',
        'name',
        'terminal',
        'timezone',
    ];

    public function departingFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'origin_id');
    }

    public function arrivingFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'destination_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return "{$this->city} ({$this->code})";
    }
}
