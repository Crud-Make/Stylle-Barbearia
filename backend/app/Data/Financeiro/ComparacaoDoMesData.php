<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * O mês anterior no mesmo trecho, para comparar: até o mesmo dia enquanto o mês corre ("2026-08-16"
 * para 16/09) e inteiro quando o mês já terminou. Valores em centavos.
 */
final class ComparacaoDoMesData extends Data
{
    public function __construct(
        public string $mes,
        public string $ateODia,
        public int $atendimentos,
        public int $entradasCentavos,
        public int $lucroCentavos,
    ) {}
}
