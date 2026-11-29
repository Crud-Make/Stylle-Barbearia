<?php

declare(strict_types=1);

namespace App\Queries\Cadastros;

use App\Data\Cadastros\ProdutoVendidoData;
use App\Enums\TipoProduto;
use App\Models\Profissional;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * Os produtos que o barbeiro vendeu no mês, somados por produto (só revenda, sem o expositor), do mais vendido ao menos vendido.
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
        return DB::table('vendas')
            ->join('produtos', 'produtos.id', '=', 'vendas.produto_id')
            ->where('vendas.vendedor_id', $profissional->id)
            ->where('produtos.tipo', TipoProduto::Revenda->value)
            ->whereBetween('vendas.data', [$mes->startOfMonth()->toDateString(), $mes->endOfMonth()->toDateString()])
            ->groupBy('produtos.id', 'produtos.nome')
            ->selectRaw('produtos.nome, sum(vendas.quantidade) as quantidade, sum(vendas.valor_total) as total')
            ->orderByDesc('quantidade')
            ->orderBy('produtos.nome')
            ->get()
            ->map(fn (object $linha): ProdutoVendidoData => new ProdutoVendidoData(
                produto: is_string($linha->nome ?? null) ? $linha->nome : '',
                quantidade: is_numeric($linha->quantidade ?? null) ? (int) $linha->quantidade : 0,
                totalCentavos: Dinheiro::centavos(is_string($linha->total ?? null) ? $linha->total : '0'),
            ))
            ->all();
    }
}
