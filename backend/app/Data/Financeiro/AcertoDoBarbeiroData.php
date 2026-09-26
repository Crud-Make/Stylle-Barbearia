<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * A conta final de um barbeiro no mês, em centavos, como nas abas de barbeiro da planilha:
 * comissão dos cortes + comissão dos produtos que vendeu + caixinha − vales descontados da
 * comissão = quanto ele recebe.
 */
final class AcertoDoBarbeiroData extends Data
{
    public function __construct(
        public string $id,
        public string $nome,
        public int $atendimentos,
        public int $servicosCentavos,
        public int $comissaoServicosCentavos,
        public int $comissaoProdutosCentavos,
        public int $caixinhaCentavos,
        public int $valesCentavos,
        public int $aReceberCentavos,
    ) {}
}
