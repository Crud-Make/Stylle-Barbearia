<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FormaPagamento;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Venda;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venda>
 */
class VendaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produto_id' => Produto::factory(),
            'vendedor_id' => Profissional::factory(),
            'cliente_id' => null,
            'data' => today(),
            'quantidade' => 1,
            'valor_total' => '45.00',
            'comissao_valor' => '4.50',
            'forma_pagamento' => FormaPagamento::Pix,
            'observacao' => null,
        ];
    }

    /**
     * Venda do expositor: sem vendedor e sem comissão.
     */
    public function doExpositor(): static
    {
        return $this->state(fn (): array => ['produto_id' => Produto::factory()->expositor(), 'vendedor_id' => null, 'comissao_valor' => '0.00']);
    }
}
