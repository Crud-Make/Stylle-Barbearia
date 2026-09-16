<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Profissional ativo que atende (barbeiro ou dono que corta).
 */
final class OpcaoDeBarbeiroData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {}
}
