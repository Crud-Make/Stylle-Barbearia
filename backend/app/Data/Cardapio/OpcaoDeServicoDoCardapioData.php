<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use Spatie\LaravelData\Data;

/**
 * Serviço ativo que um estilo do cardápio pode cobrar, no formulário do dono.
 */
final class OpcaoDeServicoDoCardapioData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {}
}
