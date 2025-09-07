<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cenario>
 */
class CenarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'versao' => fake()->unique()->regexify('v[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,2}'),
            'descricao' => fake()->text(200),
            'created_at' => fake()->dateTimeBetween('-1 years', 'now'),
        ];
    }
}
