<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Passenger extends Model
{
    protected $fillable = [
        'booking_id',
        'title',
        'full_name',
        'identity_type',
        'identity_number',
        'seat_number',
        'eticket_number',
        'is_checked_in',
        'checked_in_at',
        'boarding_pass_code',
    ];

    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function seat(): HasOne
    {
        return $this->hasOne(Seat::class);
    }

    public function getFormattedNameAttribute(): string
    {
        return "{$this->title} {$this->full_name}";
    }
}
