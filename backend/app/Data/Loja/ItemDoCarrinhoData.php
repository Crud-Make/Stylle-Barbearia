<?php

declare(strict_types=1);

namespace App\Data\Loja;

/**
 * Um produto do carrinho: quantidade e a comissão combinada na hora ("33.33"; "0" sem comissão).
 */
final readonly class ItemDoCarrinhoData
{
    public function __construct(
        public string $produtoId,
        public int $quantidade,
        public string $comissaoPercentual,
    ) {}
}
