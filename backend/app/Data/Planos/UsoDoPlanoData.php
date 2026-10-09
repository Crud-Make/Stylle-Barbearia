<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Uma vinda marcada no plano (um quadradinho preenchido): o dia e quem atendeu, se o uso veio de um
 * atendimento.
 */
final class UsoDoPlanoData extends Data
{
    public function __construct(
        public string $data,
        public ?string $barbeiro,
    ) {}
}
