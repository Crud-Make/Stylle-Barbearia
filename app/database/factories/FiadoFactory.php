<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FormaPagamento;
use App\Models\Cliente;
use App\Models\Fiado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fiado>
 */
class FiadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'valor' => '30.00',
            'data' => today(),
            'descricao' => 'Corte',
            'quitado_em' => null,
            'forma_pagamento_quitacao' => null,
        ];
    }

    /**
     * Fiado já pago.
     */
    public function quitado(): static
    {
        return $this->state(fn (): array => ['quitado_em' => today(), 'forma_pagamento_quitacao' => FormaPagamento::Pix]);
    }
}
