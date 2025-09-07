<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Fornecedor;
use App\Models\Cenario;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Insumo>
 */
class InsumoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cenario_id'     => Cenario::factory(),
            'nome'           => fake()->words(2, true),
            'tipo'           => fake()->randomElement(['matéria-prima','serviço','componente']),
            'unidade_medida' => fake()->randomElement(['un','kg','m','l']),
            'custo_unitario' => fake()->randomFloat(2, 1, 9999),
            'fornecedor_id'  => fake()->boolean(70) ? Fornecedor::factory() : null,
        ];
    }
}
