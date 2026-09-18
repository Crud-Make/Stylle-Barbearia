<?php

declare(strict_types=1);

namespace App\Actions\Loja;

use App\Data\Loja\SalvarProdutoData;
use App\Enums\TipoProduto;
use App\Models\Produto;

/**
 * Cadastra um produto da loja ou altera um existente. Produto não é apagado: sai de venda com
 * ativo = false, para não quebrar o histórico de vendas. O estoque não muda por aqui: só pela
 * entrada, saída e venda (MovimentarEstoque, VenderDaLoja).
 */
final class SalvarProduto
{
    public function handle(SalvarProdutoData $dados, ?Produto $produto = null): Produto
    {
        $produto ??= new Produto(['tipo' => TipoProduto::Revenda]);

        $produto->fill([
            'nome' => $dados->nome,
            'preco' => $dados->preco,
            'comissao_percentual' => $dados->comissaoPercentual,
            'ativo' => $dados->ativo,
            'estoque_minimo' => $dados->estoqueMinimo,
        ])->save();

        return $produto;
    }
}
