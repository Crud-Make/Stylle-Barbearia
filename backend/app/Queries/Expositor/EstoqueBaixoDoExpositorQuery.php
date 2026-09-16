<?php

declare(strict_types=1);

namespace App\Queries\Expositor;

use App\Data\Expositor\EstoqueBaixoData;
use App\Models\Produto;

/**
 * Bebidas ativas do expositor no estoque mínimo ou abaixo, por nome, para o aviso do painel.
 * Uma consulta, sem gravar nada.
 */
final class EstoqueBaixoDoExpositorQuery
{
    /**
     * @return array<int, EstoqueBaixoData>
     */
    public function handle(): array
    {
        return Produto::query()
            ->doExpositor()
            ->whereColumn('estoque', '<=', 'estoque_minimo')
            ->get(['nome', 'estoque', 'estoque_minimo'])
            ->map(fn (Produto $produto): EstoqueBaixoData => new EstoqueBaixoData($produto->nome, $produto->estoque ?? 0, $produto->estoque_minimo))
            ->all();
    }
}
