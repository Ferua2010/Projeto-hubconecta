<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    public const STATUSES = [
        'pendente' => 'Pendente',
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    protected $fillable = [
        'member_id', 'room_id', 'date', 'start_time', 'end_time', 'status', 'total', 'notes',
    ];

    protected function casts(): array
    {
        return ['date' => 'date', 'total' => 'decimal:2'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(CatalogItem::class, 'booking_items')
            ->withPivot('quantity', 'unit_price')->withTimestamps();
    }

    public function getInicioAttribute(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function getFimAttribute(): string
    {
        return substr($this->end_time, 0, 5);
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['pendente', 'confirmado'], true);
    }
}
