<?php

declare(strict_types=1);

namespace App\Actions\Loja;

use App\Actions\Cadastros\GarantirCliente;
use App\Data\Loja\ItemDoCarrinhoData;
use App\Data\Loja\VenderDaLojaData;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\Venda;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Vende o carrinho da loja no caixa do dia (hoje, ou o dia passado que o dono abriu): uma venda por produto, todas com o mesmo vendedor,
 * forma de pagamento, cliente e carrinho. O preço é o do cadastro na hora; a comissão é o
 * percentual combinado no carrinho sobre o valor do item, arredondada ao centavo.
 *
 * Produto com estoque contado baixa o estoque e registra o movimento de venda; faltando unidade,
 * o carrinho inteiro é recusado. Produto sem contagem (estoque null) vende sem baixar.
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
        $clienteId = $this->garantirCliente->handle($dados->clienteId, $dados->clienteNovo, $dados->clienteNovoTelefone);
        $produtos = Produto::query()->whereKey(array_map(fn (ItemDoCarrinhoData $item) => $item->produtoId, $dados->itens))
            ->where('tipo', TipoProduto::Revenda)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $this->conferirEstoque($dados->itens, $produtos);

        return collect($dados->itens)->map(function (ItemDoCarrinhoData $item) use ($dados, $clienteId, $produtos): Venda {
            $produto = $produtos->get($item->produtoId) ?? throw new \RuntimeException('Produto fora da loja.');
            $valor = Dinheiro::centavos($produto->preco) * $item->quantidade;

            $venda = Venda::query()->create([
                'carrinho_id' => $dados->carrinhoId,
                'produto_id' => $produto->id,
                'vendedor_id' => $dados->vendedorId,
                'cliente_id' => $clienteId,
                'data' => $dados->data ?? Hoje::data()->toDateString(),
                'quantidade' => $item->quantidade,
                'valor_total' => number_format($valor / 100, 2, '.', ''),
                'comissao_valor' => number_format(round($valor * (float) $item->comissaoPercentual / 100) / 100, 2, '.', ''),
                'forma_pagamento' => $dados->formaPagamento,
            ]);
            $this->baixar($produto, $venda, $item->quantidade);

            return $venda;
        })->values();
    }

    /**
     * @param  list<ItemDoCarrinhoData>  $itens
     * @param  Collection<string, Produto>  $produtos
     */
    private function conferirEstoque(array $itens, Collection $produtos): void
    {
        foreach ($itens as $i => $item) {
            $produto = $produtos->get($item->produtoId);

            if ($produto?->estoque !== null && $produto->estoque < $item->quantidade) {
                throw ValidationException::withMessages([
                    "itens.{$i}.quantidade" => "Só há {$produto->estoque} de {$produto->nome} no estoque.",
                ]);
            }
        }
    }

    private function baixar(Produto $produto, Venda $venda, int $quantidade): void
    {
        if ($produto->estoque === null) {
            return;
        }

        $produto->decrement('estoque', $quantidade);
        MovimentoLoja::query()->create([
            'produto_id' => $produto->id,
            'tipo' => TipoMovimentoLoja::Venda,
            'quantidade' => $quantidade,
            'venda_id' => $venda->id,
        ]);
    }

    /**
     * @return Collection<int, Venda>
     */
    private function vendasDoCarrinho(string $carrinhoId): Collection
    {
        return Venda::query()->where('carrinho_id', $carrinhoId)->get()->values();
    }
}
