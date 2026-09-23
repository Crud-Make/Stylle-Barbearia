<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * O fechamento gravado de um mês: quem fechou, quando (no fuso da barbearia, "01/10/2026 09:12"),
 * a observação e os totais daquele momento, em centavos.
 */
final class FechamentoDoMesData extends Data
{
    public function __construct(
        public string $fechadoPor,
        public string $fechadoEm,
        public ?string $observacao,
        public int $entradasCentavos,
        public int $lucroCentavos,
    ) {}
}
