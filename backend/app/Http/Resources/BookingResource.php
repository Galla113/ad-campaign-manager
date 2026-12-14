<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'screen' => new ScreenResource($this->whenLoaded('screen')),
            'art_url' => asset('storage/' . $this->art_path),
            'art_width' => $this->art_width,
            'art_height' => $this->art_height,
            'daily_price' => (float) $this->daily_price,
            'days' => $this->days,
            'total_price' => (float) $this->total_price,
        ];
    }
}
