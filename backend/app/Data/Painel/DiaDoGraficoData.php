<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Um dia na barra do gráfico "cortes por dia". Dia sem movimento entra com zero, para o gráfico
 * mostrar o buraco em vez de encurtar.
 */
final class DiaDoGraficoData extends Data
{
    public function __construct(
        public string $data,
        public int $atendimentos,
        public int $faturamentoCentavos,
    ) {}
}
