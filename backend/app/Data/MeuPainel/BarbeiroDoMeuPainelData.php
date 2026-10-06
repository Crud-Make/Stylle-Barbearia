<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use Spatie\LaravelData\Data;

/**
 * Quem é o dono do Meu painel: nome e foto para o cabeçalho do app.
 */
final class BarbeiroDoMeuPainelData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public ?string $fotoUrl,
    ) {}
}
