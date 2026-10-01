<?php

declare(strict_types=1);

namespace App\Queries\Loja;

use App\Data\Loja\MovimentoDaLojaData;
use App\Data\Loja\VendaDoProdutoData;
use App\Data\Loja\VendasDoProdutoData;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\Venda;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * O que saiu de um produto da loja no mês, para o modal do dono: cada venda (com vendedor, cliente,
 * forma e comissão) e as entradas e saídas de estoque. As baixas de venda ficam de fora dos
 * movimentos, porque já aparecem como venda. Só lê.
 *
 * Índices usados: vendas_produto_idx, movimentos_loja_produto_criado_em_idx.
 */
final class VendasDoProdutoQuery
{
    public function handle(string $produtoId, CarbonImmutable $mes): VendasDoProdutoData
    {
        $produto = Produto::query()->where('tipo', TipoProduto::Revenda)->findOrFail($produtoId);
        $inicio = $mes->startOfMonth();
        $fim = $mes->endOfMonth();

        $vendas = Venda::query()
            ->with(['vendedor:id,nome', 'cliente:id,nome'])
            ->where('produto_id', $produto->id)
            ->whereBetween('data', [$inicio->toDateString(), $fim->toDateString()])
            ->orderByDesc('data')->orderByDesc('criado_em')
            ->get();

        $movimentos = MovimentoLoja::query()
            ->with(['produto:id,nome', 'registradoPor:id,name'])
            ->where('produto_id', $produto->id)
            ->where('tipo', '!=', TipoMovimentoLoja::Venda)
            ->whereBetween('criado_em', [$inicio->startOfDay()->utc(), $fim->endOfDay()->utc()])
            ->latest('criado_em')
            ->get();

        return new VendasDoProdutoData(
            produtoId: $produto->id,
            nome: $produto->nome,
            mes: $inicio->format('Y-m'),
            estoque: $produto->estoque,
            vendidos: (int) $vendas->sum(fn (Venda $v): int => $v->quantidade),
            totalCentavos: (int) $vendas->sum(fn (Venda $v): int => Dinheiro::centavos($v->valor_total)),
            comissaoCentavos: (int) $vendas->sum(fn (Venda $v): int => Dinheiro::centavos($v->comissao_valor)),
            vendas: array_values($vendas->map(fn (Venda $v): VendaDoProdutoData => self::venda($v))->all()),
            movimentos: array_values($movimentos->map(fn (MovimentoLoja $m): MovimentoDaLojaData => MovimentosDaLojaQuery::paraData($m))->all()),
        );
    }

    private static function venda(Venda $venda): VendaDoProdutoData
    {
        $lancada = $venda->criado_em?->setTimezone(Hoje::FUSO);
        $dia = $venda->data->toDateString();

        return new VendaDoProdutoData(
            id: $venda->id,
            dia: $dia,
            // Lançada no caixa de um dia passado, a hora do lançamento não é a da venda.
            hora: $lancada !== null && $lancada->toDateString() === $dia ? $lancada->format('H:i') : null,
            quantidade: $venda->quantidade,
            valorCentavos: Dinheiro::centavos($venda->valor_total),
            formaPagamento: $venda->forma_pagamento,
            vendedor: $venda->vendedor?->nome,
            comissaoCentavos: Dinheiro::centavos($venda->comissao_valor),
            cliente: $venda->cliente?->nome,
        );
    }
}
