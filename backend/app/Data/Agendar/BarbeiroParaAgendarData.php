<?php

declare(strict_types=1);

namespace App\Data\Agendar;

use Spatie\LaravelData\Data;

/**
 * Barbeiro que o cliente pode escolher no link, com os dias da semana em que trabalha (0 = domingo).
 */
final class BarbeiroParaAgendarData extends Data
{
    /**
     * @param  array<int, int>  $diasDaSemana
     */
    public function __construct(
        public string $id,
        public string $nome,
        public array $diasDaSemana,
    ) {}
}
