<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FormaPagamento;
use App\Models\Assinatura;
use App\Models\Cliente;
use App\Models\Plano;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assinatura>
 */
class AssinaturaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plano_id' => Plano::factory(),
            'cliente_id' => Cliente::factory(),
            'vendedor_id' => null,
            'inicio' => today(),
            'fim' => today()->addDays(30),
            'valor_pago' => '120.00',
            'forma_pagamento' => FormaPagamento::Pix,
            'observacao' => null,
        ];
    }
}
