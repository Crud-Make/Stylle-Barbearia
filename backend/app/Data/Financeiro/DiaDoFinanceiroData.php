<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * Um dia do relatório do Financeiro, com as contas do Caixa do dia em centavos: entradas são
 * serviços + caixinha + vendas; lucro é serviços + vendas − comissões − saídas. infantis são os
 * atendimentos de criança. caixa diz se o dia teve caixa e se foi fechado ("aberto", "fechado" ou
 * null sem caixa).
 */
final class DiaDoFinanceiroData extends Data
{
    public function __construct(
        public string $data,
        public int $atendimentos,
        public int $infantis,
        public int $servicosCentavos,
        public int $caixinhaCentavos,
        public int $vendasCentavos,
        public int $entradasCentavos,
        public int $comissoesCentavos,
        public int $saidasCentavos,
        public int $lucroCentavos,
        public ?string $caixa,
    ) {}
}
