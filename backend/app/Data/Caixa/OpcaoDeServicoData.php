<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Serviço ativo com o preço de tabela em centavos, que sugere o valor cobrado.
 */
final class OpcaoDeServicoData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public string $categoria,
        public int $precoCentavos,
    ) {}
}
