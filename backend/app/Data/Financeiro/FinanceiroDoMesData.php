<?php

declare(strict_types=1);

namespace App\Data\Financeiro;

use App\Data\Caixa\EntradaPorFormaData;
use Spatie\LaravelData\Data;

/**
 * O mês do Financeiro, do dia 1 até o último dia (o mês corrente, até hoje): os totais em
 * centavos com as contas do Caixa do dia, as entradas por forma, o relatório dia a dia, os dias
 * com caixa ainda aberto, as saídas por categoria, o mês anterior no mesmo trecho (para comparar)
 * e o fechamento, se o mês já foi fechado. podeFechar diz se o mês já terminou e ainda não foi
 * fechado.
 */
final class FinanceiroDoMesData extends Data
{
    /**
     * @param  list<EntradaPorFormaData>  $entradasPorForma
     * @param  list<DiaDoFinanceiroData>  $dias
     * @param  list<string>  $diasComCaixaAberto
     * @param  list<SaidaPorCategoriaData>  $saidasPorCategoria
     */
    public function __construct(
        public string $mes,
        public int $atendimentos,
        public int $servicosCentavos,
        public int $caixinhaCentavos,
        public int $vendasCentavos,
        public int $entradasCentavos,
        public int $comissoesCentavos,
        public int $saidasCentavos,
        public int $lucroCentavos,
        public array $entradasPorForma,
        public array $dias,
        public array $diasComCaixaAberto,
        public ?FechamentoDoMesData $fechamento,
        public bool $podeFechar,
        public array $saidasPorCategoria = [],
        public ?ComparacaoDoMesData $mesAnterior = null,
        public int $atendimentosInfantis = 0,
        /** Salários fixos do mês, já descontados do lucro (fora das saídas do caixa e das comissões). */
        public int $salariosCentavos = 0,
        public int $planoCentavos = 0,
        public int $vendaDePlanosCentavos = 0,
    ) {}
}
