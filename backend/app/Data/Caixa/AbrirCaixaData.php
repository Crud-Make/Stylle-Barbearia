<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Carbon\CarbonImmutable;

/**
 * Entrada de AbrirCaixa, já validada: o dia e o fundo de troco em decimal ("150.00").
 */
final readonly class AbrirCaixaData
{
    public function __construct(
        public CarbonImmutable $data,
        public string $valorAbertura,
    ) {}
}
