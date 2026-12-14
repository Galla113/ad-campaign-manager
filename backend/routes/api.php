<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScreenController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\BookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/screens', [ScreenController::class, 'index']);
Route::post('/campaigns', [CampaignController::class, 'store']);
Route::get('/campaigns', [CampaignController::class, 'index']);
Route::get('/campaigns/{campaign}', [CampaignController::class, 'show']);
Route::get('/campaigns/{campaign}/available-screens', [CampaignController::class, 'availableScreens']);
Route::post('/campaigns/{campaign}/bookings', [BookingController::class, 'store']);
Route::get('/campaigns/{campaign}/report', [CampaignController::class, 'report']);