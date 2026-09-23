<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * O que um barbeiro fez no caixa do dia: atendimentos (com os de plano e combo) e o valor dos
 * serviços pagos, sem caixinha, em centavos.
 */
final class BarbeiroNoCaixaData extends Data
{
    public function __construct(
        public string $nome,
        public int $atendimentos,
        public int $valorCentavos,
    ) {}
}
