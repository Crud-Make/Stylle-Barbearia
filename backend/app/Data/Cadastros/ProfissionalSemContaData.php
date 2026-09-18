<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use App\Enums\Papel;
use Spatie\LaravelData\Data;

/**
 * Integrante ativo sem login: uma das opções de "Essa conta é de" na liberação de acesso.
 */
final class ProfissionalSemContaData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public Papel $papel,
    ) {}
}
