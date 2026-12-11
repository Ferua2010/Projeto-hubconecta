<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'cpf_cnpj' => $this->cpf_cnpj_formatado,
            'email'    => $this->email,
            'phone'    => $this->phone,
            'plan'     => $this->plan,
            'bookings' => BookingResource::collection($this->whenLoaded('bookings')),
        ];
    }
}
