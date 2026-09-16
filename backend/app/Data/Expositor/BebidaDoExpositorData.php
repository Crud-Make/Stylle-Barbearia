<?php

declare(strict_types=1);

namespace App\Data\Expositor;

use Spatie\LaravelData\Data;

/**
 * Bebida ativa do expositor com preço em centavos e o estoque atual.
 */
final class BebidaDoExpositorData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $precoCentavos,
        public int $estoque,
        public int $estoqueMinimo,
    ) {}
}
