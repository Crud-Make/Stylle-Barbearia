<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Quantos cortes caíram numa faixa de duas horas de um dia da semana, somando os últimos 30 dias.
 * `diaSemana` é o ISO do Postgres (1 = segunda, 7 = domingo); `hora` é a hora em que a faixa começa.
 */
final class FaixaDeHorarioData extends Data
{
    public function __construct(
        public int $diaSemana,
        public int $hora,
        public int $atendimentos,
    ) {}
}
