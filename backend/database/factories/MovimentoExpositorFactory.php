<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MovimentoExpositor>
 */
class MovimentoExpositorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory()->expositor(),
            'tipo' => TipoMovimentoExpositor::Entrada,
            'quantidade' => 6,
            'venda_id' => null,
            'motivo' => null,
            'registrado_por' => null,
            'chave_idempotencia' => fake()->uuid(),
        ];
    }

    /**
     * Acerto de contagem: sumiram duas unidades.
     */
    public function ajuste(): static
    {
        return $this->state(fn (): array => ['tipo' => TipoMovimentoExpositor::Ajuste, 'quantidade' => -2, 'motivo' => 'Contagem da noite']);
    }
}
