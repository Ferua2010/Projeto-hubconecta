<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    public const TYPES = [
        'sala_reuniao' => 'Sala de reunião',
        'auditorio' => 'Auditório',
        'estacao_privativa' => 'Estação privativa',
    ];

    protected $fillable = ['name', 'type', 'capacity', 'price_per_hour', 'active'];

    protected function casts(): array
    {
        return ['price_per_hour' => 'decimal:2', 'active' => 'boolean'];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
