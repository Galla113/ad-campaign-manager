<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;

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

    public function occupiedOn(CarbonInterface $day): int
    {
        return $this->bookings()
            ->whereHas('campaign', function ($query) use ($day) {
                $query->whereDate('start_date', '<=', $day)
                    ->whereDate('end_date', '>=', $day);
            })
            ->count();
    }

    public function freeSlots(string $start, string $end): int {
        $maxOccupied = 0;

        foreach (CarbonPeriod::create($start, $end) as $day) {
            $maxOccupied = max($maxOccupied, $this->occupiedOn($day));
        }

        return $this->slots - $maxOccupied;
    }

    public function artProblem(int $width, int $height): ?string {
        if($width * $this->height !== $height * $this->width){
            return 'El arte no tiene la misma proporción que la pantalla.';
        }

        if($width < $this->width || $height < $this->height) {
            return 'La resolución del arte es menor a lo requerido en la pantalla.';
        }

        return null;
    }
}
