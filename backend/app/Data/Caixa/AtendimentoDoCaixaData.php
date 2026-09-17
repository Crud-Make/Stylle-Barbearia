<?php

declare(strict_types=1);

namespace App\Data\Caixa;

use Spatie\LaravelData\Data;

/**
 * Um atendimento lançado hoje, como aparece na lista do caixa. Valores em centavos.
 */
final class AtendimentoDoCaixaData extends Data
{
    public function __construct(
        public string $id,
        public ?string $hora,
        public string $barbeiro,
        public string $servicos,
        public ?string $corte,
        public string $cliente,
        public ?string $formaPagamento,
        public int $valorCentavos,
        public int $caixinhaCentavos,
    ) {}
}
