<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plano>
 */
class PlanoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->words(2, true),
            'preco' => '120.00',
            'quantidade_usos' => 4,
            'validade_dias' => 30,
            'ativo' => true,
        ];
    }
}
