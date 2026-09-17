<?php

declare(strict_types=1);

namespace App\Data;

use App\Support\Fidelidade;
use Spatie\LaravelData\Data;

/**
 * Progresso do cliente no programa de fidelidade do mês corrente: "2 de 3" ou corte ganho.
 */
final class FidelidadeData extends Data
{
    public function __construct(
        public int $atendimentosNoMes,
        public int $atendimentosPorCorte,
        public bool $ganhouCorte,
    ) {}

    public static function doMes(int $atendimentosNoMes): self
    {
        return new self(
            atendimentosNoMes: $atendimentosNoMes,
            atendimentosPorCorte: Fidelidade::ATENDIMENTOS_POR_CORTE,
            ganhouCorte: Fidelidade::ganhouCorte($atendimentosNoMes),
        );
    }
}
