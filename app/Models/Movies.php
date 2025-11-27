<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'description',
        'genre',           // ← added
        'duration',        // ← added (in minutes)
        'release_date',    // ← added
        'poster',
        'trailer_url',     // ← added
        'show_time',       // date & time of screening
        'ticket_price',
        'total_seats',
        'available_seats',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'show_time'       => 'datetime',       // e.g., 2025-12-01 19:30:00
            'release_date'    => 'date',            // optional: only date
            'ticket_price'    => 'decimal:2',
            'total_seats'     => 'integer',
            'available_seats' => 'integer',
            'is_active'       => 'boolean',
        ];
    }

    // Relationships
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Helper scopes / methods
    public function isSoldOut(): bool
    {
        return $this->available_seats <= 0;
    }

    public function hasPassed(): bool
    {
        return $this->show_time->isPast();
    }

    public function isUpcoming(): bool
    {
        return $this->show_time->isFuture();
    }
}