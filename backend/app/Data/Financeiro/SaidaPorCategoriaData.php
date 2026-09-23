<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * Quanto saiu do caixa no mês numa categoria (contas, produtos, vale, outros), em centavos.
 */
final class SaidaPorCategoriaData extends Data
{
    public function __construct(
        public string $categoria,
        public int $totalCentavos,
    ) {}
}
