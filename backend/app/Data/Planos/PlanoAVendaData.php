<?php

declare(strict_types=1);

namespace App\Data\Planos;

use Spatie\LaravelData\Data;

/**
 * Um plano à venda como o dono edita na aba Planos: preço, quantos atendimentos dá (cada um vale o
 * preço ÷ atendimentos) e o prazo em dias.
 */
final class PlanoAVendaData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $precoCentavos,
        public int $atendimentos,
        public int $validadeDias,
    ) {}
}
