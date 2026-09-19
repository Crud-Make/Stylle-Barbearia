<?php

declare(strict_types=1);

namespace App\Queries\Combos;

use App\Data\Combos\ComboData;
use App\Models\Plano;
use App\Support\Dinheiro;

/**
 * Combos ativos do Clube de Vantagens, do mais barato ao mais caro, com o serviço que cada um cobre.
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
                servico: $plano->servicos->pluck('nome')->implode(' ou ') ?: '—',
            ))
            ->all());
    }
}
