<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'date'       => $this->date->toDateString(),
            'start_time' => $this->inicio,
            'end_time'   => $this->fim,
            'status'     => $this->status,
            'total'      => (float) $this->total,
            'notes'      => $this->notes,
            'member'     => new MemberResource($this->whenLoaded('member')),
            'room'       => new RoomResource($this->whenLoaded('room')),
            'items'      => CatalogItemResource::collection($this->whenLoaded('items')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
