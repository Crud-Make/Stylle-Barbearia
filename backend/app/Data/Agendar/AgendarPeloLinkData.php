<?php

declare(strict_types=1);

namespace App\Data\Agendar;

use Carbon\CarbonImmutable;

/**
 * Entrada de AgendarPeloLink, já validada. O telefone chega em E.164.
 */
final readonly class AgendarPeloLinkData
{
    /**
     * @param  list<string>  $servicoIds
     */
    public function __construct(
        public string $chaveIdempotencia,
        public string $nome,
        public string $telefone,
        public string $profissionalId,
        public CarbonImmutable $inicio,
        public array $servicoIds,
    ) {}
}
