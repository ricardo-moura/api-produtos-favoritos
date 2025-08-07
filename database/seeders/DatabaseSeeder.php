<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        $clientes = Cliente::factory(10)->create();
        $produtos = Produto::factory(20)->create();

        // Para cada cliente, vincula de 1 a 5 produtos aleatórios como favoritos
        foreach ($clientes as $cliente) {
            $produtosFavoritos = $produtos->random(rand(1, 5))->pluck('id')->toArray();
            $cliente->produtosFavoritos()->attach($produtosFavoritos);
        }
    }
}
