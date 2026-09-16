<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Avaliacao;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Avaliacao>
 */
class AvaliacaoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'atendente_id' => Profissional::factory()->atendente(),
            'cliente_id' => null,
            'data' => today(),
        ];
    }
}
