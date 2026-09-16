<?php

declare(strict_types=1);

namespace App\Data\Expositor;

use App\Enums\FormaPagamento;

/**
 * Entrada de VenderDoExpositor, já validada.
 */
final readonly class VenderDoExpositorData
{
    public function __construct(
        public string $chaveIdempotencia,
        public string $produtoId,
        public int $quantidade,
        public FormaPagamento $formaPagamento,
    ) {}
}
