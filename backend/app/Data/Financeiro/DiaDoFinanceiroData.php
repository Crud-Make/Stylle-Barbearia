<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use Spatie\LaravelData\Data;

/**
 * Um dia do relatório do Financeiro, em centavos: entradas são o dinheiro que entrou no caixa
 * (serviços + caixinha + vendas + venda de planos); lucro é serviços + plano + vendas − comissões −
 * saídas, com o plano contando só a parte de cada corte feito no dia (plano), não a venda. infantis são os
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
        public int $planoCentavos = 0,
        public int $vendaDePlanosCentavos = 0,
    ) {}
}
