<?php

declare(strict_types=1);

namespace App\Data\Painel;

use Spatie\LaravelData\Data;

/**
 * Totais do dia da barbearia inteira. Dinheiro em centavos; o controller omite os centavos de
 * quem não pode ver valores.
 */
final class IndicadoresDaBarbeariaData extends Data
{
    public function __construct(
        public int $atendimentos,
        public int $faturamentoCentavos,
        public int $vendasQuantidade,
        public int $vendasCentavos,
        public int $caixinhaCentavos,
        public ?ProgressoDaMetaData $progresso,
        /** Bebidas do expositor do dia, fora de vendas (que é só a loja). */
        public int $bebidasQuantidade = 0,
        public int $bebidasCentavos = 0,
    ) {}
}
