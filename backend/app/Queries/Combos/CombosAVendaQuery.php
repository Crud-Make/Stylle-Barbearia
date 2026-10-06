<?php

declare(strict_types=1);

namespace App\Queries\Combos;

use App\Data\Combos\ComboData;
use App\Models\Plano;
use App\Models\Servico;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Illuminate\Database\Eloquent\Relations\Pivot;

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

    /** O que o plano cobre: "Cabelo ou Barba" no combo; "4× Barba + 4× Cabelo" no plano mensal. */
    private static function cobre(Plano $plano): string
    {
        $servicos = $plano->servicos->sortBy('nome');

        if (! $plano->ehMensal()) {
            return $servicos->pluck('nome')->implode(' ou ') ?: '—';
        }

        return $servicos->map(fn (Servico $s): string => self::quantidade($s).'× '.$s->nome)->implode(' + ') ?: '—';
    }

    /** Quantos usos do serviço o plano mensal dá (coluna quantidade do pivot plano_servicos). */
    private static function quantidade(Servico $servico): int
    {
        $pivot = $servico->getRelation('pivot');

        return $pivot instanceof Pivot ? Coluna::inteiro($pivot->getAttribute('quantidade')) : 0;
    }
}
