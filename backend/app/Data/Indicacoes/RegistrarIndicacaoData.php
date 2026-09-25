<?php

declare(strict_types=1);

namespace App\Data\Indicacoes;

/**
 * Entrada de RegistrarIndicacao, já validada: o cliente que indicou e o nome de quem ele trouxe.
 */
final readonly class RegistrarIndicacaoData
{
    public function __construct(
        public string $chaveIdempotencia,
        public string $clienteId,
        public string $indicadoNome,
    ) {}
}
