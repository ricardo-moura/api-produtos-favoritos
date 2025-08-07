<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Cliente::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake('pt_BR')->name(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }

    /**
     * Indicate that the cliente should have a specific domain email.
     */
    public function withDomain(string $domain): static
    {
        return $this->state(fn (array $attributes) => [
            'email' => fake()->unique()->userName() . '@' . $domain,
        ]);
    }

    /**
     * Indicate that the cliente should be a corporate client.
     */
    public function corporate(): static
    {
        return $this->state(fn (array $attributes) => [
            'nome' => fake('pt_BR')->company(),
            'email' => fake()->unique()->companyEmail(),
        ]);
    }
}
