<?php

namespace Database\Seeders;

use App\Models\Fornecedor;
use App\Models\Cenario;
use App\Models\Insumo;
use App\Models\Jogo;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // jogos com empresas e usuários alocados (feito no afterCreating)
        Jogo::factory()
         ->count(10)
         ->for(
             Cenario::factory()
             ->has(
                 Insumo::factory()
                     ->count(8)
                     ->for(Fornecedor::factory()), // seta fornecedor_id
                 'insumos'
             )
         )->create();

        $this->call([
            ShieldSeeder::class,
            AdminUserSeeder::class
        ]);
    }
}
