<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FormaPagamento;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Profissional;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Atendimento>
 */
class AtendimentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agendamento_id' => null,
            'profissional_id' => Profissional::factory(),
            'cliente_id' => Cliente::factory(),
            'data' => today(),
            'hora' => '10:00',
            'valor' => '35.00',
            'forma_pagamento' => FormaPagamento::Pix,
            'caixinha' => '0.00',
            'observacao' => null,
            'chave_idempotencia' => null,
            'infantil' => false,
        ];
    }

    /**
     * Corte de criança, marcado com o botão Infantil do caixa.
     */
    public function infantil(): static
    {
        return $this->state(fn (): array => ['infantil' => true]);
    }

    /**
     * Corte que sai de um plano: sem cobrança no caixa, valendo a parte dele no plano (R$ 100 ÷ 4).
     */
    public function doPlano(): static
    {
        return $this->state(fn (): array => ['valor' => '0.00', 'valor_plano' => '25.00', 'forma_pagamento' => null]);
    }
}
