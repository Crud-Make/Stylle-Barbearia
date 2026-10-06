<?php

declare(strict_types=1);

namespace App\Data\MeuPainel;

use Spatie\LaravelData\Data;

/**
 * O "Recebe" do barbeiro no mês ("2026-10"), igual ao Acerto do Financeiro: salário fixo +
 * comissão dos cortes + comissão dos produtos + caixinha − vales, em centavos, com o acumulado dia
 * a dia até hoje (ou até o fim do mês, se já terminou).
 */
final class GanhoDoMesData extends Data
{
    /**
     * @param  list<GanhoDoDiaData>  $dias
     */
    public function __construct(
        public string $mes,
        public int $comissaoServicosCentavos,
        public int $comissaoProdutosCentavos,
        public int $caixinhaCentavos,
        public int $valesCentavos,
        public int $salarioCentavos,
        public int $totalCentavos,
        public array $dias,
    ) {}
}
