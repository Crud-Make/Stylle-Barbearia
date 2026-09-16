<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\Profissional;
use App\Models\User;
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
            'categoria' => CategoriaDespesa::Outros,
            'forma_pagamento' => FormaPagamento::Dinheiro,
        ];
    }

    /**
     * Gasto de um profissional, descontado da comissão dele.
     */
    public function descontadaDaComissao(): static
    {
        return $this->state(fn (): array => ['profissional_id' => Profissional::factory(), 'descontar_da_comissao' => true]);
    }

    /**
     * Saída registrada no caixa do dia por alguém da equipe.
     */
    public function doCaixa(): static
    {
        return $this->state(fn (): array => [
            'caixa_id' => Caixa::factory(),
            'registrado_por' => User::factory(),
            'data' => today('America/Sao_Paulo'),
            'chave_idempotencia' => fake()->uuid(),
        ]);
    }
}
