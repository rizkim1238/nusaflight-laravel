<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'travel_date',
        'trip_type',
        'contact_name',
        'contact_email',
        'contact_phone',
        'total_passengers',
        'cabin_class',
        'base_amount',
        'tax_amount',
        'discount_amount',
        'final_amount',
        'voucher_code',
        'payment_method',
        'payment_status',
        'payment_time',
        'booking_status',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'payment_time' => 'datetime',
        'base_amount' => 'integer',
        'tax_amount' => 'integer',
        'discount_amount' => 'integer',
        'final_amount' => 'integer',
        'total_passengers' => 'integer',
    ];

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(Passenger::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'PAID';
    }

    public function isCheckedIn(): bool
    {
        return $this->booking_status === 'CHECKED_IN' || $this->passengers()->where('is_checked_in', true)->exists();
    }

    public function getFormattedFinalAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->final_amount, 0, ',', '.');
    }

    public function getFormattedTravelDateAttribute(): string
    {
        return $this->travel_date ? $this->travel_date->translatedFormat('d F Y') : '-';
    }
}
