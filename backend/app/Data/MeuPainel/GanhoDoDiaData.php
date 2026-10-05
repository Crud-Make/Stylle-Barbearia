<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use Spatie\LaravelData\Data;

/**
 * O ganho acumulado do barbeiro do dia 1 até o dia do mês, em centavos, e o do mês passado até o
 * mesmo dia (ou até o último dia dele, se o mês passado for mais curto). Sem o salário fixo.
 */
final class GanhoDoDiaData extends Data
{
    public function __construct(
        public int $dia,
        public int $acumuladoCentavos,
        public int $mesPassadoCentavos,
    ) {}
}
