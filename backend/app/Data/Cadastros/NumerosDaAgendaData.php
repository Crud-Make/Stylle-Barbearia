<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * A agenda de um barbeiro no mês: horários marcados (todos) e, deles, os atendidos, as faltas e os
 * desmarcados.
 */
final class NumerosDaAgendaData extends Data
{
    public function __construct(
        public int $marcados,
        public int $atendidos,
        public int $faltas,
        public int $desmarcados,
    ) {}

    public static function vazia(): self
    {
        return new self(0, 0, 0, 0);
    }
}
