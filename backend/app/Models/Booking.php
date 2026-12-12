<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'campaign_id',
        'screen_id',
        'art_path',
        'art_width',
        'art_height',
        'daily_price',
        'days',
        'total_price',
    ];
}
