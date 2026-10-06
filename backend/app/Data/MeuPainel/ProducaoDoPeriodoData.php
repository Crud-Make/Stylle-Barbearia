<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use Spatie\LaravelData\Data;

/**
 * A produção do barbeiro num período (inclusive nas duas pontas): atendimentos fechados no caixa,
 * serviços feitos (corte + barba contam 2), faturado em serviços e caixinha, em centavos, e os
 * atendimentos dia a dia (só os dias com atendimento).
 */
final class ProducaoDoPeriodoData extends Data
{
    /**
     * @param  list<AtendimentosNoDiaData>  $porDia
     */
    public function __construct(
        public string $inicio,
        public string $fim,
        public int $atendimentos,
        public int $servicos,
        public int $faturadoCentavos,
        public int $caixinhaCentavos,
        public array $porDia,
    ) {}
}
