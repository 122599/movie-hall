<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'ticket_price',
        'total_seats',
        'available_seats',
        'show_time',
        'is_active',
    ];

    protected $casts = [
        'show_time' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function isSoldOut()
    {
        return $this->available_seats <= 0;
    }

    public function hasPassed()
    {
        return $this->show_time ? $this->show_time->isPast() : false;
    }
}
