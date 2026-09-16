<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Meta de atendimentos do período (semana ou mês) e o que falta para bater.
 */
final class ProgressoDaMetaData extends Data
{
    public function __construct(
        public string $periodo,
        public string $inicio,
        public string $fim,
        public int $meta,
        public int $realizados,
        public int $faltam,
        public int $metaDeHoje,
        public int $diasUteisRestantes,
    ) {}
}
