<?php

declare(strict_types=1);

namespace App\Data\Caixa;

/**
 * Entrada de FecharCaixa, já validada: o dinheiro contado em decimal e uma observação opcional.
 */
final readonly class FecharCaixaData
{
    public function __construct(
        public string $valorContado,
        public ?string $observacao,
    ) {}
}
