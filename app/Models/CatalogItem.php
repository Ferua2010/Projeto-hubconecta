<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CatalogItem extends Model
{
    use HasFactory;

    public const TYPES = ['produto' => 'Produto', 'servico' => 'Serviço'];
    public const STATUSES = ['ativo' => 'Ativo', 'inativo' => 'Inativo'];

    protected $fillable = [
        'name', 'description', 'type', 'category', 'price',
        'status', 'duration_minutes', 'stock',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'duration_minutes' => 'integer', 'stock' => 'integer'];
    }

    public function bookings(): BelongsToMany
    {
        return $this->belongsToMany(Booking::class, 'booking_items')
            ->withPivot('quantity', 'unit_price')->withTimestamps();
    }
}
