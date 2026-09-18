<?php

declare(strict_types=1);

namespace App\Queries\Loja;

use App\Data\Loja\OpcoesDaLojaData;
use App\Data\Loja\VendedorDaLojaData;
use App\Models\Produto;
use App\Models\Profissional;

/**
 * Opções do "Vender produto" no caixa: produtos ativos da loja e quem pode ser o vendedor.
 *
 * Índices usados: a loja e a equipe são poucas linhas; leitura por tipo/ativo.
 */
final class OpcoesDaLojaQuery
{
    public function handle(): OpcoesDaLojaData
    {
        return new OpcoesDaLojaData(
            produtos: array_values(Produto::aVendaNaLoja()->get()->map(fn (Produto $p) => LojaQuery::paraData($p))->all()),
            vendedores: array_values(Profissional::paraVale()->get()->map(fn (Profissional $p) => new VendedorDaLojaData($p->id, $p->nome))->all()),
        );
    }
}
