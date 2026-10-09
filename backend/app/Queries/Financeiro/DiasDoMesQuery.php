<?php

declare(strict_types=1);

namespace App\Queries\Financeiro;

use App\Data\Financeiro\DiaDoFinanceiroData;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * O relatório dia a dia do Financeiro, de `inicio` a `fim`, um dia por linha mesmo sem movimento,
 * com as contas do Caixa do dia (CaixaDoDiaQuery): serviços e caixinha só do que tem forma de
 * pagamento, vendas da loja e do expositor, saídas do caixa do dia e comissões (serviço pela faixa
 * que o barbeiro alcança no período da regra dele até aquele dia, com a parte do plano dos cortes de
 * plano, mais a comissão gravada em cada venda). O plano (docs/negocio.md, 08/10) conta à parte: a
 * venda (combos e planos) é dinheiro que entrou na gaveta no dia (vendaDePlanos, nas entradas), mas o
 * lucro só conta a parte do plano de cada corte feito (plano = valor_plano, R$ 25 no Master), no dia
 * em que o cliente vem. Uma consulta, sem gravar nada.
 *
 * Índices usados: atendimentos_data_idx, vendas_data_idx, caixas.data (unique), despesas_caixa_id_idx.
 */
final class DiasDoMesQuery
{
    /**
     * @return list<DiaDoFinanceiroData>
     */
    public function handle(CarbonImmutable $inicio, CarbonImmutable $fim): array
    {
        $linhas = DB::select(<<<'SQL'
            with periodo as (
              select cast(? as date) as inicio, cast(? as date) as fim, cast(? as date) as inicio_das_faixas
            ),
            atendidos as (
              select a.data, count(*) as atendimentos, count(*) filter (where a.infantil) as infantis,
                coalesce(sum(a.valor) filter (where a.forma_pagamento is not null), 0) as servicos,
                coalesce(sum(a.caixinha) filter (where a.forma_pagamento is not null), 0) as caixinha,
                coalesce(sum(a.valor_plano), 0) as plano
              from atendimentos a, periodo p
              where a.data between p.inicio and p.fim
              group by a.data
            ),
            vendidos as (
              select vd.data, sum(vd.valor_total) as vendas from vendas vd, periodo p
              where vd.data between p.inicio and p.fim and vd.forma_pagamento is not null
              group by vd.data
            ),
            planos_vendidos as (
              select s.inicio as data, sum(s.valor_pago) as venda_de_planos from assinaturas s, periodo p
              where s.inicio between p.inicio and p.fim and s.chave_idempotencia is not null and s.forma_pagamento is not null
              group by s.inicio
            ),
            comissoes_de_venda as (
              select vd.data, sum(vd.comissao_valor) as comissao from vendas vd, periodo p
              where vd.data between p.inicio and p.fim
              group by vd.data
            ),
            saidas as (
              select c.data, sum(d.valor) as saidas
              from despesas d join caixas c on c.id = d.caixa_id, periodo p
              where c.data between p.inicio and p.fim
              group by c.data
            ),
            producao as (
              select a.profissional_id, a.data, count(*) as atendimentos,
                coalesce(sum(a.valor) filter (where a.forma_pagamento is not null), 0) + coalesce(sum(a.valor_plano), 0) as servicos
              from atendimentos a, periodo p
              where a.data between p.inicio_das_faixas and p.fim
              group by a.profissional_id, a.data
            ),
            acumulado as (
              select pr.profissional_id, pr.data, pr.servicos,
                sum(pr.atendimentos) over (
                  partition by pr.profissional_id, date_trunc(case when r.periodo = 'mensal' then 'month' else 'week' end, pr.data)
                  order by pr.data
                ) as atendimentos_do_periodo
              from producao pr
              join regras_comissao r on r.profissional_id = pr.profissional_id
            ),
            comissoes_de_servico as (
              select ac.data, sum(round(ac.servicos * f.percentual / 100, 2)) as comissao
              from acumulado ac
              join lateral (
                select fx.percentual from regras_comissao_faixas fx
                where fx.profissional_id = ac.profissional_id and fx.a_partir_de <= ac.atendimentos_do_periodo
                order by fx.a_partir_de desc limit 1
              ) f on true, periodo p
              where ac.data >= p.inicio
              group by ac.data
            )
            select
              cast(dia as date)::text as data,
              coalesce(at.atendimentos, 0) as atendimentos,
              coalesce(at.infantis, 0) as infantis,
              coalesce(at.servicos, 0) as servicos,
              coalesce(at.caixinha, 0) as caixinha,
              coalesce(vn.vendas, 0) as vendas,
              coalesce(at.plano, 0) as plano,
              coalesce(pv.venda_de_planos, 0) as venda_de_planos,
              coalesce(cs.comissao, 0) + coalesce(cv.comissao, 0) as comissoes,
              coalesce(sd.saidas, 0) as saidas,
              case when cx.id is null then null when cx.fechado_em is null then 'aberto' else 'fechado' end as caixa
            from periodo p
            cross join generate_series(p.inicio, p.fim, interval '1 day') as dia
            left join atendidos at on at.data = cast(dia as date)
            left join vendidos vn on vn.data = cast(dia as date)
            left join planos_vendidos pv on pv.data = cast(dia as date)
            left join comissoes_de_venda cv on cv.data = cast(dia as date)
            left join comissoes_de_servico cs on cs.data = cast(dia as date)
            left join saidas sd on sd.data = cast(dia as date)
            left join caixas cx on cx.data = cast(dia as date)
            order by dia
            SQL, [
            $inicio->toDateString(),
            $fim->toDateString(),
            // A faixa da comissão conta desde o começo da semana do dia 1 (regra semanal).
            $inicio->startOfWeek(CarbonImmutable::MONDAY)->toDateString(),
        ]);

        $dias = [];

        foreach ($linhas as $linha) {
            if ($linha instanceof stdClass) {
                $dias[] = self::dia($linha);
            }
        }

        return $dias;
    }

    private static function dia(stdClass $linha): DiaDoFinanceiroData
    {
        $servicos = Dinheiro::centavos(Coluna::texto($linha->servicos));
        $caixinha = Dinheiro::centavos(Coluna::texto($linha->caixinha));
        $vendas = Dinheiro::centavos(Coluna::texto($linha->vendas));
        $comissoes = Dinheiro::centavos(Coluna::texto($linha->comissoes));
        $saidas = Dinheiro::centavos(Coluna::texto($linha->saidas));
        $plano = Dinheiro::centavos(Coluna::texto($linha->plano));
        $vendaDePlanos = Dinheiro::centavos(Coluna::texto($linha->venda_de_planos));

        return new DiaDoFinanceiroData(
            data: Coluna::texto($linha->data),
            atendimentos: Coluna::inteiro($linha->atendimentos),
            infantis: Coluna::inteiro($linha->infantis),
            servicosCentavos: $servicos,
            caixinhaCentavos: $caixinha,
            vendasCentavos: $vendas,
            entradasCentavos: $servicos + $caixinha + $vendas + $vendaDePlanos,
            comissoesCentavos: $comissoes,
            saidasCentavos: $saidas,
            lucroCentavos: $servicos + $plano + $vendas - $comissoes - $saidas,
            caixa: Coluna::textoOuNulo($linha->caixa),
            planoCentavos: $plano,
            vendaDePlanosCentavos: $vendaDePlanos,
        );
    }
}
