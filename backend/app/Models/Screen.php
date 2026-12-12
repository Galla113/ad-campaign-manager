<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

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
}
