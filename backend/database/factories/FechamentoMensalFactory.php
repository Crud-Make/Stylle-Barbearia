<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\FechamentoMensal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FechamentoMensal>
 */
class FechamentoMensalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mes' => '2026-08-01',
            'atendimentos' => 0,
            'servicos' => '0.00',
            'caixinha' => '0.00',
            'vendas' => '0.00',
            'entradas_pix' => '0.00',
            'entradas_dinheiro' => '0.00',
            'entradas_cartao' => '0.00',
            'comissoes' => '0.00',
            'saidas' => '0.00',
            'lucro' => '0.00',
            'fechado_por' => User::factory(),
            'fechado_em' => now(),
        ];
    }
}
