<?php

declare(strict_types=1);

namespace App\Data\Expositor;

/**
 * Entrada de ReporExpositor, já validada: quantas unidades entraram de cada bebida.
 */
final readonly class ReporExpositorData
{
    /**
     * @param  array<string, int>  $quantidades  produto_id → unidades (> 0)
     */
    public function __construct(
        public string $chaveIdempotencia,
        public array $quantidades,
    ) {}
}
