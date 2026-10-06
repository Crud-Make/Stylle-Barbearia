<?php

declare(strict_types=1);

namespace App\Queries\MeuPainel;

use App\Data\Financeiro\AcertoDoBarbeiroData;
use App\Data\MeuPainel\GanhoDoDiaData;
use App\Data\MeuPainel\GanhoDoMesData;
use App\Queries\Financeiro\AcertoDosBarbeirosQuery;
use App\Support\Coluna;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * O ganho do barbeiro no mês: o total e as partes vêm do próprio AcertoDosBarbeirosQuery (o mesmo
 * número do Financeiro); o acumulado dia a dia, deste mês e do mês passado, sai da mesma conta do
 * acerto feita por dia (faixa alcançada no fim de cada dia, arredondada por dia) só para ele.
 *
 * Índices usados: atendimentos_profissional_data_idx, vendas_vendedor_data_idx, despesas_profissional_data_idx.
 */
final class GanhoDoMesDoBarbeiroQuery
{
    public function __construct(private readonly AcertoDosBarbeirosQuery $acerto) {}

    public function handle(string $profissionalId, CarbonImmutable $mes): GanhoDoMesData
    {
        $inicio = $mes->startOfMonth();
        $acerto = collect($this->acerto->handle($inicio))->first(fn (AcertoDoBarbeiroData $linha): bool => $linha->id === $profissionalId);
        $ultimoDia = $inicio->isSameMonth(Hoje::data()) ? Hoje::data()->day : $inicio->daysInMonth;

        return new GanhoDoMesData(
            mes: $inicio->format('Y-m'),
            comissaoServicosCentavos: $acerto->comissaoServicosCentavos ?? 0,
            comissaoProdutosCentavos: $acerto->comissaoProdutosCentavos ?? 0,
            caixinhaCentavos: $acerto->caixinhaCentavos ?? 0,
            valesCentavos: $acerto->valesCentavos ?? 0,
            salarioCentavos: $acerto->salarioCentavos ?? 0,
            totalCentavos: $acerto->aReceberCentavos ?? 0,
            dias: self::acumulados(
                $this->porDia($profissionalId, $inicio),
                $this->porDia($profissionalId, $inicio->subMonthNoOverflow()),
                $ultimoDia,
            ),
        );
    }

    /**
     * @param  array<int, int>  $doMes  ganho em centavos por dia do mês
     * @param  array<int, int>  $doMesPassado
     * @return list<GanhoDoDiaData>
     */
    private static function acumulados(array $doMes, array $doMesPassado, int $ultimoDia): array
    {
        $dias = [];
        $acumulado = 0;
        $mesPassado = 0;

        for ($dia = 1; $dia <= $ultimoDia; $dia++) {
            $acumulado += $doMes[$dia] ?? 0;
            $mesPassado += $doMesPassado[$dia] ?? 0;
            $dias[] = new GanhoDoDiaData(dia: $dia, acumuladoCentavos: $acumulado, mesPassadoCentavos: $mesPassado);
        }

        return $dias;
    }

    /**
     * Comissão dos cortes + comissão dos produtos + caixinha − vales de cada dia do mês, em centavos.
     *
     * @return array<int, int> dia do mês => centavos
     */
    private function porDia(string $profissionalId, CarbonImmutable $inicio): array
    {
        $linhas = DB::select(<<<'SQL'
            with periodo as (
              select cast(? as date) as inicio, cast(? as date) as fim, cast(? as date) as inicio_das_faixas
            ),
            producao as (
              select a.data, count(*) as atendimentos,
                coalesce(sum(a.valor) filter (where a.forma_pagamento is not null), 0) + coalesce(sum(a.valor_plano), 0) as servicos,
                coalesce(sum(a.caixinha) filter (where a.forma_pagamento is not null), 0) as caixinha
              from atendimentos a, periodo p
              where a.profissional_id = ? and a.data between p.inicio_das_faixas and p.fim
              group by a.data
            ),
            acumulado as (
              select pr.*,
                sum(pr.atendimentos) over (
                  partition by date_trunc(case when r.periodo = 'mensal' then 'month' else 'week' end, pr.data)
                  order by pr.data
                ) as atendimentos_do_periodo
              from producao pr
              left join regras_comissao r on r.profissional_id = ?
            ),
            movimentos as (
              select ac.data, coalesce(round(ac.servicos * f.percentual / 100, 2), 0) + ac.caixinha as valor
              from acumulado ac
              left join lateral (
                select fx.percentual from regras_comissao_faixas fx
                where fx.profissional_id = ? and fx.a_partir_de <= ac.atendimentos_do_periodo
                order by fx.a_partir_de desc limit 1
              ) f on true, periodo p
              where ac.data >= p.inicio
              union all
              select vd.data, vd.comissao_valor from vendas vd, periodo p
              where vd.vendedor_id = ? and vd.data between p.inicio and p.fim
              union all
              select d.data, -d.valor from despesas d, periodo p
              where d.profissional_id = ? and d.descontar_da_comissao and d.data between p.inicio and p.fim
            )
            select extract(day from data) as dia, sum(valor) as valor from movimentos group by data
            SQL, [
            $inicio->toDateString(),
            $inicio->endOfMonth()->toDateString(),
            $inicio->startOfWeek(CarbonImmutable::MONDAY)->toDateString(),
            $profissionalId, $profissionalId, $profissionalId, $profissionalId, $profissionalId,
        ]);

        $porDia = [];

        foreach ($linhas as $linha) {
            if ($linha instanceof stdClass) {
                $porDia[Coluna::inteiro($linha->dia)] = Dinheiro::centavos(Coluna::texto($linha->valor));
            }
        }

        return $porDia;
    }
}
