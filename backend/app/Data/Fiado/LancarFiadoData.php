<?php

declare(strict_types=1);

namespace App\Data\Fiado;

/**
 * Entrada de LancarFiado, já validada: quem deve, quanto (decimal, "30.00"), desde quando e o porquê.
 */
final readonly class LancarFiadoData
{
    public function __construct(
        public string $chaveIdempotencia,
        public string $clienteId,
        public string $valor,
        public string $data,
        public ?string $descricao,
    ) {}
}
