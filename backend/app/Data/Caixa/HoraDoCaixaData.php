<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Atendimentos lançados numa hora do dia (hora 9 = das 9h00 às 9h59).
 */
final class HoraDoCaixaData extends Data
{
    public function __construct(
        public int $hora,
        public int $atendimentos,
    ) {}
}
