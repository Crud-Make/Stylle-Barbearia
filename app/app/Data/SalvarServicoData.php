<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\CategoriaServico;

/**
 * Entrada de SalvarServico, já validada pelo SalvarServicoRequest.
 */
final readonly class SalvarServicoData
{
    public function __construct(
        public string $nome,
        public CategoriaServico $categoria,
        public string $preco,
        public int $duracaoMin,
        public bool $ativo,
    ) {}
}
