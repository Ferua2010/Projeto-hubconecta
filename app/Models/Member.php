<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    public const PLANS = ['avulso' => 'Avulso', 'flex' => 'Flex', 'corporativo' => 'Corporativo'];

    protected $fillable = ['name', 'cpf_cnpj', 'email', 'phone', 'plan'];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** CPF/CNPJ com máscara para exibição. */
    protected function cpfCnpjFormatado(): Attribute
    {
        return Attribute::get(function () {
            $d = $this->cpf_cnpj;
            return match (strlen($d)) {
                11 => preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $d),
                14 => preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $d),
                default => $d,
            };
        });
    }
}
