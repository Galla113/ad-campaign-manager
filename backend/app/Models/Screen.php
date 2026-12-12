<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Screen extends Model
{
    protected $fillable = [
        'name',
        'type',
        'country',
        'city',
        'width',
        'height',
        'slots',
        'daily_price',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
