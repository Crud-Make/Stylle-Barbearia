<?php

declare(strict_types=1);

namespace App\Data\Planos;

/**
 * Entrada de AlterarPlano, já validada: preço em decimal ("200.00"), quantos atendimentos o plano
 * dá e o prazo em dias.
 */
final readonly class AlterarPlanoData
{
    public function __construct(
        public string $preco,
        public int $atendimentos,
        public int $validadeDias,
    ) {}
}
