<?php

declare(strict_types=1);

namespace App\Data\Loja;

/**
 * Entrada de SalvarProduto, já validada: preço e comissão em decimal ("25.00", "20.00") e o
 * estoque mínimo (no mínimo ou abaixo, o produto aparece como acabando).
 */
final readonly class SalvarProdutoData
{
    public function __construct(
        public string $nome,
        public string $preco,
        public ?string $comissaoPercentual,
        public bool $ativo,
        public int $estoqueMinimo = 3,
    ) {}
}
