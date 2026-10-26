<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flight extends Model
{
    protected $fillable = [
        'flight_number',
        'airline',
        'airline_class',
        'aircraft',
        'origin_id',
        'destination_id',
        'depart_time',
        'arrive_time',
        'duration',
        'flight_type',
        'cabin_class',
        'base_price',
        'tax_price',
        'total_price',
        'baggage',
        'cabin_baggage',
        'facilities',
        'seats_left',
        'badge',
        'badge_color',
        'time_category',
        'status',
        'gate',
        'terminal',
        'altitude',
        'speed',
    ];

    protected $casts = [
        'facilities' => 'array',
        'base_price' => 'integer',
        'tax_price' => 'integer',
        'total_price' => 'integer',
        'seats_left' => 'integer',
    ];

    public function origin(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'origin_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'destination_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function getFormattedBasePriceAttribute(): string
    {
        return 'Rp ' . number_format($this->base_price, 0, ',', '.');
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }
}
