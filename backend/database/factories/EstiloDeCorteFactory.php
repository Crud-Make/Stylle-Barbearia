<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CategoriaDeCorte;
use App\Models\EstiloDeCorte;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EstiloDeCorte>
 */
class EstiloDeCorteFactory extends Factory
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
            'descricao' => null,
            'categoria' => CategoriaDeCorte::Degrade,
            'servico_id' => Servico::factory(),
            'foto_path' => null,
            'ativo' => true,
        ];
    }

    /**
     * Estilo tirado da vitrine.
     */
    public function inativo(): static
    {
        return $this->state(fn (): array => ['ativo' => false]);
    }
}
