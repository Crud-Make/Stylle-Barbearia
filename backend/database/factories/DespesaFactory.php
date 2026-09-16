<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Despesa;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Despesa>
 */
class DespesaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profissional_id' => null,
            'data' => today(),
            'valor' => '20.00',
            'descricao' => 'Material de limpeza',
            'descontar_da_comissao' => false,
        ];
    }

    /**
     * Gasto de um profissional, descontado da comissão dele.
     */
    public function descontadaDaComissao(): static
    {
        return $this->state(fn (): array => ['profissional_id' => Profissional::factory(), 'descontar_da_comissao' => true]);
    }
}
