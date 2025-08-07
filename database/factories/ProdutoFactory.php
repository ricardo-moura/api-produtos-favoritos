<?php

namespace Database\Factories;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdutoFactory extends Factory
{
    protected $model = Produto::class;

    public function definition(): array
    {
        return [
            'produto_externo_id' => $this->faker->unique()->numberBetween(1000, 9999),
            'titulo' => $this->faker->words(3, true),
            'preco' => $this->faker->randomFloat(2, 10, 2000),
            'descricao' => $this->faker->sentence(),
            'categoria' => $this->faker->word(),
            'image' => $this->faker->imageUrl(),
            'taxa_avaliacao' => $this->faker->randomFloat(1, 1, 5),
            'quantidade_avaliacao' => $this->faker->numberBetween(1, 1000),
        ];
    }
}