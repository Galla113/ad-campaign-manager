<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Campaign;
use App\Models\Screen;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Campaign $campaign)
    {
        $screen = Screen::findOrFail($request->validated('screen_id'));
        $art = $request->file('art');

        if ($campaign->bookings()->where('screen_id', $screen->id)->exists()) {
            throw ValidationException::withMessages([
                'screen_id' => 'Esta campaña ya tiene una reserva en este medio.',
            ]);
        }

        [$width, $height] = getimagesize($art->getRealPath());

        $problem = $screen->artProblem($width, $height);

        if ($problem) {
            throw ValidationException::withMessages(['art' => $problem]);
        }

        $start = $campaign->start_date->toDateString();
        $end = $campaign->end_date->toDateString();

        if ($screen->freeSlots($start, $end) < 1) {
            throw ValidationException::withMessages([
                'screen_id' => 'Este medio no tiene slots libres en todas las fechas de la campaña.',
            ]);
        }

        $days = $campaign->days();
        $dailyPrice = $screen->daily_price;

        $booking = $campaign->bookings()->create([
            'screen_id' => $screen->id,
            'art_path' => $art->store('arts', 'public'),
            'art_width' => $width,
            'art_height' => $height,
            'daily_price' => $dailyPrice,
            'days' => $days,
            'total_price' => round($dailyPrice * $days, 2),
        ]);

        return new BookingResource($booking->load('screen'));
    }
}
