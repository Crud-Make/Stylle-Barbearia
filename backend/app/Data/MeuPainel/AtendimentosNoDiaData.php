<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use Spatie\LaravelData\Data;

/**
 * Quantos atendimentos o barbeiro fechou num dia ("2026-10-01"), para o gráfico do período.
 */
final class AtendimentosNoDiaData extends Data
{
    public function __construct(
        public string $data,
        public int $atendimentos,
    ) {}
}
