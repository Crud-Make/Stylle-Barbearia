<?php

declare(strict_types=1);

namespace App\Data\Planos;

/**
 * Entrada de CriarPlano, já validada: o nome e os mesmos valores da edição (preço em decimal
 * "150.00", atendimentos e prazo em dias).
 */
final readonly class CriarPlanoData
{
    public function __construct(
        public string $nome,
        public AlterarPlanoData $valores,
    ) {}
}
