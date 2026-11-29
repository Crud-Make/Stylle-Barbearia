<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\ProdutoVendidoData;
use App\Data\Cadastros\VendaDoBarbeiroData;
use App\Enums\TipoProduto;
use App\Models\Profissional;
use App\Models\Venda;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Os produtos que o barbeiro vendeu no mês (só revenda, sem o expositor), do mais vendido ao menos
 * vendido, cada um com as vendas e o cliente de cada uma.
 *
 * Índice usado: vendas (vendedor_id, data).
 */
final class ProdutosVendidosQuery
{
    /**
     * @return array<int, ProdutoVendidoData>
     */
    public function handle(Profissional $profissional, CarbonImmutable $mes): array
    {
        return Venda::query()
            ->where('vendedor_id', $profissional->id)
            ->whereBetween('data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->whereRelation('produto', 'tipo', TipoProduto::Revenda->value)
            ->with(['produto:id,nome', 'cliente:id,nome'])
            ->orderByDesc('data')
            ->orderByDesc('criado_em')
            ->get()
            ->groupBy('produto_id')
            ->map(fn (Collection $vendas): ProdutoVendidoData => self::produto($vendas))
            ->sortBy([fn (ProdutoVendidoData $a, ProdutoVendidoData $b): int => $b->quantidade <=> $a->quantidade, ['produto', 'asc']])
            ->values()
            ->all();
    }

    /** @param  Collection<int, Venda>  $vendas */
    private static function produto(Collection $vendas): ProdutoVendidoData
    {
        $linhas = $vendas->map(fn (Venda $venda): VendaDoBarbeiroData => new VendaDoBarbeiroData(
            data: $venda->data->toDateString(),
            cliente: $venda->cliente?->nome,
            quantidade: $venda->quantidade,
            totalCentavos: Dinheiro::centavos($venda->valor_total),
        ));

        return new ProdutoVendidoData(
            produto: $vendas->firstOrFail()->produto->nome ?? '',
            quantidade: $linhas->sum(fn (VendaDoBarbeiroData $v): int => $v->quantidade),
            totalCentavos: $linhas->sum(fn (VendaDoBarbeiroData $v): int => $v->totalCentavos ?? 0),
            vendas: $linhas->values()->all(),
        );
    }
}
