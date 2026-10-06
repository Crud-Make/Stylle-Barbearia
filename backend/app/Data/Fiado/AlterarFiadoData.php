<?php

declare(strict_types=1);

namespace App\Data\Fiado;

/**
 * Entrada de AlterarFiado, já validada: o valor (decimal, "30.00"), a data e a descrição novos.
 */
final readonly class AlterarFiadoData
{
    public function __construct(
        public string $valor,
        public string $data,
        public ?string $descricao,
    ) {}
}
