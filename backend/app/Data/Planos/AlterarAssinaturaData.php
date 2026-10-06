<?php

declare(strict_types=1);

namespace App\Data\Planos;

/**
 * Entrada de AlterarAssinatura, já validada: o cliente, quem vendeu e a observação.
 */
final readonly class AlterarAssinaturaData
{
    public function __construct(
        public string $clienteId,
        public ?string $vendedorId,
        public ?string $observacao,
    ) {}
}
