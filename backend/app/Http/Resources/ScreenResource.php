<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScreenResource extends JsonResource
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
            'name' => $this->name,
            'type' => $this->type,
            'country' => $this->country,
            'city' => $this->city,
            'width' => $this->width,
            'height' => $this->height,
            'resolution' => $this->width . 'x' . $this->height,
            'slots' => $this->slots,
            'daily_price' => (float) $this->daily_price,

            'free_slots' => $this->whenHas('free_slots'),
        ];
    }
}
