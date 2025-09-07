<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cenario;
use App\Models\Empresa;
use App\Models\User;
use App\Models\Jogo;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jogo>
 */
class JogoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => 'Jogo ' . $this->faker->unique()->numerify('###'),
            'codigo' => fake()->unique()->regexify('[A-Z0-9]{6}'),
            'status' => fake()->randomElement(['ativo', 'inativo']),
            'cenario_id' => Cenario::factory(),
            'periodo_atual' => fake()->numberBetween(1, 6),
            'created_at' => fake()->dateTimeBetween('-1 years', 'now'),
        ];
    }

    public function ativo(): self
    {
        return $this->state(fn () => ['status' => 'ativo']);
    }

    public function configure(): self
    {
        return $this->afterCreating(function (Jogo $jogo) {
            // cria 3–5 empresas e anexa ao jogo (jogo_empresas)
            $empresas = Empresa::factory()->count($this->faker->numberBetween(3, 5))->create();
            $jogo->empresas()->attach($empresas->pluck('id')->all());

            // cria 5–10 usuários e aloca cada um em UMA empresa do jogo (jogo_usuarios)
            $users = User::factory()->count($this->faker->numberBetween(5, 10))->create();
            foreach ($users as $user) {
                $empresaId = $empresas->random()->id;
                $jogo->usuarios()->attach($user->id, [
                    'empresa_id' => $empresaId,
                ]);
            }
        });
    }
}
