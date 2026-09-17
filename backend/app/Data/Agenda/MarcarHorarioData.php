<?php

declare(strict_types=1);

namespace App\Data\Agenda;

use Carbon\CarbonImmutable;

/**
 * Entrada de MarcarHorario, já validada. O fim não vem da tela: sai da soma das durações.
 */
final readonly class MarcarHorarioData
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $chaveIdempotencia,
        public string $profissionalId,
        public ?string $clienteId,
        public CarbonImmutable $inicio,
        public array $servicoIds,
        public ?string $observacao,
        public ?string $estiloDeCorteId = null,
    ) {}
}
