<?php

declare(strict_types=1);

namespace App\Data\Expositor;

/**
 * Entrada de AlterarPrecoDaBebida, já validada: o novo preço como decimal do banco ("10.00").
 */
final readonly class AlterarPrecoDaBebidaData
{
    public function __construct(
        public string $preco,
    ) {}
}
