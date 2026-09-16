<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Venda;
use Carbon\CarbonImmutable;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Movimento de demonstração dos últimos 30 dias (só desenvolvimento): atendimentos e vendas
 * para os barbeiros ativos, para o painel não nascer vazio antes do caixa existir.
 */
class DemonstracaoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $barbeiros = Profissional::query()->where('papel', Papel::Barbeiro)->where('ativo', true)->get();
        $clientes = Cliente::query()->pluck('id');
        $produtos = Produto::query()->where('ativo', true)->get();
        $hoje = CarbonImmutable::today('America/Sao_Paulo');

        for ($dias = 30; $dias >= 0; $dias--) {
            $dia = $hoje->subDays($dias);

            if ($dia->isSunday()) {
                continue;
            }

            foreach ($barbeiros as $indice => $barbeiro) {
                $quantidade = $dias === 0 ? 3 + $indice : random_int(2, 6);

                for ($i = 0; $i < $quantidade; $i++) {
                    Atendimento::factory()->for($barbeiro, 'profissional')->create([
                        'cliente_id' => random_int(0, 4) === 0 ? null : $clientes->random(),
                        'data' => $dia->toDateString(),
                        'hora' => sprintf('%02d:%02d', 9 + $i * 2 + $indice, random_int(0, 1) * 30),
                        'valor' => [30, 30, 45, 60][random_int(0, 3)].'.00',
                        'caixinha' => random_int(0, 3) === 0 ? '5.00' : '0.00',
                        'forma_pagamento' => [FormaPagamento::Pix, FormaPagamento::Pix, FormaPagamento::Dinheiro, FormaPagamento::Cartao][random_int(0, 3)],
                    ]);
                }

                if (random_int(0, 2) === 0 || $dias === 0) {
                    $produto = $produtos->where('tipo', 'revenda')->random();
                    Venda::factory()->for($barbeiro, 'vendedor')->create([
                        'produto_id' => $produto->id,
                        'data' => $dia->toDateString(),
                        'quantidade' => 1,
                        'valor_total' => $produto->preco,
                        'comissao_valor' => '0.00',
                    ]);
                }
            }
        }
    }
}
