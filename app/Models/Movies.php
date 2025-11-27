<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'poster',
        'show_time',
        'ticket_price',
        'total_seats',
        'available_seats',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_time' => 'datetime',
            'ticket_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function isSoldOut(): bool
    {
        return $this->available_seats <= 0;
    }

    public function hasPassed(): bool
    {
        return $this->show_time->isPast();
    }
}