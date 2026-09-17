<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use Spatie\LaravelData\Data;

/**
 * Um dia na faixa da semana da agenda: quantos clientes estão marcados (sem cancelados e faltas)
 * e se algum barbeiro trabalha nesse dia da semana.
 */
final class DiaDaSemanaData extends Data
{
    public function __construct(
        public string $data,
        public int $marcados,
        public bool $atende,
    ) {}
}
