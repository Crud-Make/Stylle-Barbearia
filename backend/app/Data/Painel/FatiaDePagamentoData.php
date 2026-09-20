<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Uma forma de pagamento no dia. `forma` é o valor do enum FormaPagamento ou "combo", para os
 * cortes do Clube de Vantagens, que não têm forma e não entram em dinheiro.
 */
final class FatiaDePagamentoData extends Data
{
    public function __construct(
        public string $forma,
        public int $atendimentos,
        public int $valorCentavos,
    ) {}
}
