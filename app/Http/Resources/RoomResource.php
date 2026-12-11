<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'type'           => $this->type,
            'capacity'       => $this->capacity,
            'price_per_hour' => (float) $this->price_per_hour,
            'active'         => $this->active,
        ];
    }
}
