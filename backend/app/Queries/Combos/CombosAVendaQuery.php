<?php

declare(strict_types=1);

namespace App\Queries\Combos;

use App\Data\Combos\ComboData;
use App\Models\Plano;
use App\Support\Dinheiro;

/**
 * Combos e planos mensais à venda, do mais barato ao mais caro, com o que cada um cobre.
 *
 * Índices usados: poucas linhas (planos) e plano_servicos pela chave primária.
 */
final class CombosAVendaQuery
{
    /**
     * @return list<ComboData>
     */
    public function handle(): array
    {
        return array_values(Plano::aVenda()->get()
            ->map(fn (Plano $plano): ComboData => new ComboData(
                id: $plano->id,
                nome: $plano->nome,
                precoCentavos: Dinheiro::centavos($plano->preco),
                usos: $plano->quantidade_usos,
                servico: self::cobre($plano),
                mensal: $plano->ehMensal(),
            ))
            ->all());
    }

    /** O que o plano cobre: "4 atendimentos (Barba e Cabelo)"; o combo do Clube, "Cabelo ou Barba". */
    private static function cobre(Plano $plano): string
    {
        $servicos = $plano->servicos->sortBy('nome')->pluck('nome');

        if (! $plano->ehMensal()) {
            return $servicos->implode(' ou ') ?: '—';
        }

        $atendimentos = $plano->quantidade_usos === 1 ? '1 atendimento' : "{$plano->quantidade_usos} atendimentos";

        return "{$atendimentos} ({$servicos->implode(' e ')})";
    }
}
