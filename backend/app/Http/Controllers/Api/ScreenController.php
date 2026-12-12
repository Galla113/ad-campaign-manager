<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ScreenResource;
use App\Models\Screen;

class ScreenController extends Controller
{
    public function index(Request $request)
    {
        $screens = Screen::query()
            ->when($request->type, fn($query, $type) => $query->where('type', $type))
            ->when($request->country, fn($query, $country) => $query->where('country', $country))
            ->when($request->city, fn($query, $city) => $query->where('city', $city))
            ->when($request->resolution, function ($query, $resolution) {
                [$width, $height] = explode('x', $resolution);
                $query->where('width', $width)->where('height', $height);
            })
            ->orderBy('country')
            ->orderBy('city')
            ->orderBy('name')
            ->get();

        return ScreenResource::collection($screens);
    }
}
