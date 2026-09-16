<?php

declare(strict_types=1);

namespace App\Queries\Expositor;

use App\Data\Expositor\BebidaDoExpositorData;
use App\Models\Produto;
use App\Support\Dinheiro;

/**
 * Bebidas ativas do expositor, por nome, com preço e estoque. Uma consulta, sem gravar nada
 * (a tabela de produtos tem poucas linhas; o filtro por tipo/ativo não pede índice).
 */
final class BebidasDoExpositorQuery
{
    /**
     * @return array<int, BebidaDoExpositorData>
     */
    public function handle(): array
    {
        return Produto::query()
            ->doExpositor()
            ->get(['id', 'nome', 'preco', 'estoque', 'estoque_minimo'])
            ->map(fn (Produto $produto): BebidaDoExpositorData => new BebidaDoExpositorData(
                id: $produto->id,
                nome: $produto->nome,
                precoCentavos: Dinheiro::centavos($produto->preco),
                estoque: $produto->estoque ?? 0,
                estoqueMinimo: $produto->estoque_minimo,
            ))
            ->all();
    }
}
