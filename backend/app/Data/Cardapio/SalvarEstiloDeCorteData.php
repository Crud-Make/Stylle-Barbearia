<?php

declare(strict_types=1);

namespace App\Data\Cardapio;

use App\Data\FotoEnviadaData;
use App\Enums\CategoriaDeCorte;

/**
 * Entrada de SalvarEstiloDeCorte, já validada. Sem foto nova e sem `removerFoto`, a foto atual fica.
 */
final readonly class SalvarEstiloDeCorteData
{
    public function __construct(
        public string $nome,
        public ?string $descricao,
        public CategoriaDeCorte $categoria,
        public string $servicoId,
        public bool $ativo,
        public ?FotoEnviadaData $foto,
        public bool $removerFoto,
    ) {}
}
