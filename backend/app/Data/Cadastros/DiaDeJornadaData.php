<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um dia da semana na jornada de um profissional (0 = domingo). Horas em "HH:MM"; sem trabalho,
 * as horas vêm nulas.
 */
final class DiaDeJornadaData extends Data
{
    public function __construct(
        public int $diaSemana,
        public bool $trabalha,
        public ?string $inicio,
        public ?string $fim,
        public ?string $almocoInicio,
        public ?string $almocoFim,
    ) {}
}
