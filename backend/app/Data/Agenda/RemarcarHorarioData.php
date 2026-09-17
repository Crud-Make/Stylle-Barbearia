<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use Carbon\CarbonImmutable;

/**
 * Entrada de RemarcarHorario, já validada: para qual barbeiro e em que início. A duração não muda.
 */
final readonly class RemarcarHorarioData
{
    public function __construct(
        public string $profissionalId,
        public CarbonImmutable $inicio,
    ) {}
}
