<?php

namespace Database\Factories;

use App\Models\CatalogItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CatalogItem> */
class CatalogItemFactory extends Factory
{
    public function definition(): array
    {
        $produto = fake()->boolean();

        return [
            'name'             => fake('pt_BR')->words(3, true),
            'description'      => fake('pt_BR')->sentence(),
            'type'             => $produto ? 'produto' : 'servico',
            'category'         => fake()->randomElement(['Equipamentos', 'Alimentação', 'Escritório', 'Serviços']),
            'price'            => fake()->randomFloat(2, 5, 300),
            'status'           => 'ativo',
            'duration_minutes' => $produto ? null : fake()->randomElement([30, 60, 120]),
            'stock'            => $produto ? fake()->numberBetween(10, 200) : null,
        ];
    }
}
