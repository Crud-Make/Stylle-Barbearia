<?php

declare(strict_types=1);

namespace App\Data\Loja;

use Spatie\LaravelData\Data;

/**
 * O que saiu de um produto da loja num mês (AAAA-MM), para o modal do dono: totais em centavos,
 * cada venda e as entradas e saídas de estoque (sem as baixas de venda, que já estão nas vendas).
 * Estoque null é "sem contagem".
 */
final class VendasDoProdutoData extends Data
{
    /**
     * @param  list<VendaDoProdutoData>  $vendas
     * @param  list<MovimentoDaLojaData>  $movimentos
     */
    public function __construct(
        public string $produtoId,
        public string $nome,
        public string $mes,
        public ?int $estoque,
        public int $vendidos,
        public int $totalCentavos,
        public int $comissaoCentavos,
        public array $vendas,
        public array $movimentos,
    ) {}
}
