<?php

declare(strict_types=1);

namespace App\Data\Cadastros;

use Spatie\LaravelData\Data;

/**
 * Um cliente que o barbeiro atendeu no mês: quantas vezes e o último dia ("2026-09-12").
 */
final class ClienteDoBarbeiroData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $vezes,
        public string $ultimaVisita,
    ) {}
}
