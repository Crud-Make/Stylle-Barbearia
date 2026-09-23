<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * Entrada de FecharMes, já validada: o mês ("2026-09") e a observação opcional do dono.
 */
final class FecharMesData extends Data
{
    public function __construct(
        public string $mes,
        public ?string $observacao,
    ) {}
}
