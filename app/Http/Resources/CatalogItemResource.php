<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CatalogItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'name'             => $this->name,
            'description'      => $this->description,
            'type'             => $this->type,
            'category'         => $this->category,
            'price'            => (float) $this->price,
            'status'           => $this->status,
            'duration_minutes' => $this->duration_minutes,
            'stock'            => $this->stock,
            // Dados do pivô aparecem quando o item vem de um agendamento
            'quantity'         => $this->whenPivotLoaded('booking_items', fn () => $this->pivot->quantity),
            'unit_price'       => $this->whenPivotLoaded('booking_items', fn () => (float) $this->pivot->unit_price),
        ];
    }
}
