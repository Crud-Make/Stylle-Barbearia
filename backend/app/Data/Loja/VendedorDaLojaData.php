<?php

declare(strict_types=1);

namespace App\Data\Loja;

use Spatie\LaravelData\Data;

/**
 * Quem pode ser o vendedor de um produto: qualquer integrante ativo da equipe.
 */
final class VendedorDaLojaData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {}
}
