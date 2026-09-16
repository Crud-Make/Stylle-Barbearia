<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Integrante ativo da equipe que pode receber um vale no caixa.
 */
final class ProfissionalDoValeData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {}
}
