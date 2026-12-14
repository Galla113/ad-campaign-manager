<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;
use App\Http\Resources\ScreenResource;
use App\Models\Screen;
use Barryvdh\DomPDF\Facade\Pdf;

class CampaignController extends Controller
{
    public function store(StoreCampaignRequest $request)
    {
        $campaign = Campaign::create($request->validated());

        return new CampaignResource($campaign);
    }

    public function index()
    {
        return CampaignResource::collection(
            Campaign::orderByDesc('start_date')->get()
        );
    }

    public function show(Campaign $campaign)
    {
        $campaign->load('bookings.screen');

        return new CampaignResource($campaign);
    }

    public function availableScreens(Campaign $campaign)
    {
        $start = $campaign->start_date->toDateString();
        $end = $campaign->end_date->toDateString();

        $screens = Screen::orderBy('country')
            ->orderBy('city')
            ->orderBy('name')
            ->get()
            ->map(function ($screen) use ($start, $end) {
                $screen->free_slots = $screen->freeSlots($start, $end);

                return $screen;
            });

        return ScreenResource::collection($screens);
    }

    public function report(Campaign $campaign)
    {
        $campaign->load('bookings.screen');

        $pdf = Pdf::loadView('reports.campaign', ['campaign' => $campaign])
            ->setPaper('a4', 'landscape');

        return $pdf->download('campana-' . $campaign->id . '.pdf');
    }
}
