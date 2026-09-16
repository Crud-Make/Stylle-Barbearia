<?php

declare(strict_types=1);

namespace App\Data\Expositor;

/**
 * Entrada de AjustarExpositor, já validada: o estoque contado na geladeira e o porquê.
 */
final readonly class AjustarExpositorData
{
    public function __construct(
        public int $estoqueContado,
        public string $motivo,
    ) {}
}
