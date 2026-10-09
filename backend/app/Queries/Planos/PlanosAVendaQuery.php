<?php

declare(strict_types=1);

namespace App\Queries\Planos;

use App\Data\Planos\PlanoAVendaData;
use App\Models\Plano;
use App\Support\Dinheiro;

/**
 * Os planos à venda (Master, Premium, VIP), do mais barato ao mais caro, para o dono editar. Duas
 * consultas (planos e serviços). Índices usados: poucas linhas.
 */
final class PlanosAVendaQuery
{
    /**
     * @return list<PlanoAVendaData>
     */
    public function handle(): array
    {
        return array_values(Plano::aVenda()->get()
            ->map(fn (Plano $plano): PlanoAVendaData => new PlanoAVendaData(
                id: $plano->id,
                nome: $plano->nome,
                precoCentavos: Dinheiro::centavos($plano->preco),
                atendimentos: $plano->quantidade_usos,
                validadeDias: $plano->validade_dias ?? 0,
            ))
            ->all());
    }
}
