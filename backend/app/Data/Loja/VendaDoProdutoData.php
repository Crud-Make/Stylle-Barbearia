<?php

declare(strict_types=1);

namespace App\Data\Loja;

use App\Enums\FormaPagamento;
use Spatie\LaravelData\Data;

/**
 * Uma venda no modal de vendas do produto: o dia (AAAA-MM-DD), a hora em que foi lançada (null
 * quando lançada noutro dia, no caixa de dia passado), valores em centavos, quem vendeu e o cliente.
 */
final class VendaDoProdutoData extends Data
{
    public function __construct(
        public string $id,
        public string $dia,
        public ?string $hora,
        public int $quantidade,
        public int $valorCentavos,
        public ?FormaPagamento $formaPagamento,
        public ?string $vendedor,
        public int $comissaoCentavos,
        public ?string $cliente,
    ) {}
}
