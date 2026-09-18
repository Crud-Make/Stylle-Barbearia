<?php

declare(strict_types=1);

namespace App\Actions\Loja;

use App\Actions\Cadastros\GarantirCliente;
use App\Data\Loja\ItemDoCarrinhoData;
use App\Data\Loja\VenderDaLojaData;
use App\Enums\TipoProduto;
use App\Models\Produto;
use App\Models\Venda;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Vende o carrinho da loja no caixa de hoje: uma venda por produto, todas com o mesmo vendedor,
 * forma de pagamento, cliente e carrinho. O preço é o do cadastro na hora; a comissão é o
 * percentual combinado no carrinho sobre o valor do item, arredondada ao centavo.
 *
 * Idempotente pelo carrinho: a mesma chave devolve as vendas já registradas (a unique
 * vendas_carrinho_produto_unique segura dois cliques ao mesmo tempo).
 */
final class VenderDaLoja
{
    public function __construct(private readonly GarantirCliente $garantirCliente) {}

    /**
     * @return Collection<int, Venda>
     */
    public function handle(VenderDaLojaData $dados): Collection
    {
        $existentes = $this->vendasDoCarrinho($dados->carrinhoId);

        if ($existentes->isNotEmpty()) {
            return $existentes;
        }

        try {
            return DB::transaction(fn (): Collection => $this->vender($dados));
        } catch (UniqueConstraintViolationException $e) {
            return $this->vendasDoCarrinho($dados->carrinhoId);
        }
    }

    /**
     * @return Collection<int, Venda>
     */
    private function vender(VenderDaLojaData $dados): Collection
    {
        $clienteId = $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo);
        $produtos = Produto::query()->whereKey(array_map(fn (ItemDoCarrinhoData $item) => $item->produtoId, $dados->itens))
            ->where('tipo', TipoProduto::Revenda)->get()->keyBy('id');

        return collect($dados->itens)->map(function (ItemDoCarrinhoData $item) use ($dados, $clienteId, $produtos): Venda {
            $produto = $produtos->get($item->produtoId) ?? throw new \RuntimeException('Produto fora da loja.');
            $valor = Dinheiro::centavos($produto->preco) * $item->quantidade;

            return Venda::query()->create([
                'carrinho_id' => $dados->carrinhoId,
                'produto_id' => $produto->id,
                'vendedor_id' => $dados->vendedorId,
                'cliente_id' => $clienteId,
                'data' => Hoje::data()->toDateString(),
                'quantidade' => $item->quantidade,
                'valor_total' => number_format($valor / 100, 2, '.', ''),
                'comissao_valor' => number_format(round($valor * (float) $item->comissaoPercentual / 100) / 100, 2, '.', ''),
                'forma_pagamento' => $dados->formaPagamento,
            ]);
        })->values();
    }

    /**
     * @return Collection<int, Venda>
     */
    private function vendasDoCarrinho(string $carrinhoId): Collection
    {
        return Venda::query()->where('carrinho_id', $carrinhoId)->get()->values();
    }
}
