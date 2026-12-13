<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Resources\CampaignResource;
use App\Models\Campaign;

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
        return new CampaignResource($campaign);
    }
}
