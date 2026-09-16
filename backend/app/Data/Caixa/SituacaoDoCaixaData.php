<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Quem abriu e fechou o caixa do dia, com os valores em centavos.
 */
final class SituacaoDoCaixaData extends Data
{
    public function __construct(
        public string $id,
        public bool $fechado,
        public string $abertoPor,
        public string $abertoAs,
        public int $valorAberturaCentavos,
        public ?string $fechadoPor,
        public ?string $fechadoAs,
        public ?int $valorContadoCentavos,
        public ?string $observacaoFechamento,
    ) {}
}
