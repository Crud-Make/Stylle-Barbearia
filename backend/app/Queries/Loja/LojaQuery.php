<?php

declare(strict_types=1);

namespace App\Queries\Loja;

use App\Data\Loja\ProdutoDaLojaData;
use App\Models\Produto;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Illuminate\Database\Eloquent\Builder;

/**
 * Produtos da loja com quantas unidades e quanto vendeu cada um no mês corrente, numa consulta
 * (withCount/withSum sobre as vendas do mês).
 *
 * Índices usados: vendas_produto_idx e vendas_data_idx.
 */
final class LojaQuery
{
    /**
     * @return list<ProdutoDaLojaData>
     */
    public function handle(): array
    {
        $hoje = Hoje::data();
        $doMes = fn (Builder $vendas): Builder => $vendas->whereBetween('data', [$hoje->startOfMonth()->toDateString(), $hoje->endOfMonth()->toDateString()]);

        return array_values(Produto::daLoja()
            ->withSum(['vendas as vendidos' => $doMes], 'quantidade')
            ->withSum(['vendas as vendido_valor' => $doMes], 'valor_total')
            ->get()
            ->map(fn (Produto $produto): ProdutoDaLojaData => self::paraData($produto))
            ->all());
    }

    public static function paraData(Produto $produto): ProdutoDaLojaData
    {
        $vendidos = $produto->getAttribute('vendidos');
        $valor = $produto->getAttribute('vendido_valor');

        return new ProdutoDaLojaData(
            id: $produto->id,
            nome: $produto->nome,
            precoCentavos: Dinheiro::centavos($produto->preco),
            comissaoPercentual: $produto->comissao_percentual,
            ativo: $produto->ativo,
            vendidosNoMes: is_numeric($vendidos) ? (int) $vendidos : 0,
            vendidoNoMesCentavos: is_numeric($valor) ? Dinheiro::centavos((string) $valor) : 0,
            estoque: $produto->estoque,
            estoqueMinimo: $produto->estoque_minimo,
        );
    }
}
