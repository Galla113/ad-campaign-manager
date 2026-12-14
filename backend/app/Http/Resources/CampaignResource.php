<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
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
            'client' => $this->client,
            'name' => $this->name,
            'start_date' => $this->start_date->toDateString(),
            'end_date' => $this->end_date->toDateString(),
            'days' => $this->days(),
            'bookings' => BookingResource::collection($this->whenLoaded('bookings')),
            'total_price' => $this->when(
                $this->relationLoaded('bookings'),
                fn () => (float) $this->bookings->sum('total_price')
            ),
        ];
    }
}
