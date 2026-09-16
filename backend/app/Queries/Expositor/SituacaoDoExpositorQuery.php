<?php

declare(strict_types=1);

namespace App\Queries\Expositor;

use App\Data\Expositor\BebidaDoExpositorData;
use App\Data\Expositor\MovimentoDoExpositorData;
use App\Data\Expositor\SituacaoDoExpositorData;
use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Support\Coluna;
use App\Support\Hoje;

/**
 * Tela do expositor: bebidas com estoque, total de unidades, quantas pedem reposição (estoque no
 * mínimo ou abaixo) e as 10 movimentações mais recentes. Duas consultas, sem gravar nada.
 *
 * Índice usado: movimentos_expositor_criado_em_idx.
 */
final class SituacaoDoExpositorQuery
{
    public const int MOVIMENTOS_RECENTES = 10;

    public function __construct(private readonly BebidasDoExpositorQuery $bebidas) {}

    public function handle(): SituacaoDoExpositorData
    {
        $bebidas = $this->bebidas->handle();

        return new SituacaoDoExpositorData(
            bebidas: $bebidas,
            totalDeItens: array_sum(array_map(fn (BebidaDoExpositorData $bebida): int => $bebida->estoque, $bebidas)),
            precisamDeReposicao: count(array_filter($bebidas, fn (BebidaDoExpositorData $bebida): bool => $bebida->estoque <= $bebida->estoqueMinimo)),
            movimentos: MovimentoExpositor::query()
                ->recentes(self::MOVIMENTOS_RECENTES)
                ->get()
                ->map(fn (MovimentoExpositor $movimento): MovimentoDoExpositorData => new MovimentoDoExpositorData(
                    id: $movimento->id,
                    quando: $movimento->criado_em?->setTimezone(Hoje::FUSO)->format('d/m H:i') ?? '',
                    bebida: Coluna::texto($movimento->getAttribute('produto_nome')),
                    tipo: $movimento->tipo,
                    quantidade: $movimento->tipo === TipoMovimentoExpositor::Saida ? -$movimento->quantidade : $movimento->quantidade,
                    quem: Coluna::textoOuNulo($movimento->getAttribute('registrado_por_nome')),
                ))
                ->all(),
        );
    }
}
