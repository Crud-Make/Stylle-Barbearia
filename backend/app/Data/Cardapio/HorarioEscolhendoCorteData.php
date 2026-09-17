<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use Spatie\LaravelData\Data;

/**
 * Horário para o qual o cliente está escolhendo o corte na vitrine ("Adriel · 10:30 com Eduardo").
 */
final class HorarioEscolhendoCorteData extends Data
{
    public function __construct(
        public string $id,
        public string $data,
        public string $hora,
        public ?string $cliente,
        public string $barbeiro,
        public ?string $estiloDeCorteId,
    ) {}
}
