<?php

declare(strict_types=1);

namespace App\Queries\Financeiro;

use App\Data\Financeiro\AcertoDoBarbeiroData;
use App\Support\Coluna;
use App\Support\Dinheiro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * O acerto de cada barbeiro no mês (a "conta final" da planilha): comissão dos cortes pela faixa que
 * ele alcança no período da regra dele, dia a dia, com a mesma conta do DiasDoMesQuery (corte com
 * forma de pagamento mais a parte do plano dos cortes de plano), mais a comissão gravada nas vendas dele, mais a caixinha, menos os vales
 * marcados para descontar da comissão, mais o salário fixo do mês (quem tem, como a atendente de
 * meio período). Entra quem teve algum desses movimentos no mês ou tem salário fixo e está ativo, de
 * quem mais recebe para quem menos. Uma consulta, sem gravar nada.
 *
 * Índices usados: atendimentos_profissional_data_idx, vendas_vendedor_data_idx, despesas_profissional_data_idx.
 */
final class AcertoDosBarbeirosQuery
{
    /**
     * @return list<AcertoDoBarbeiroData>
     */
    public function handle(CarbonImmutable $mes): array
    {
        $inicio = $mes->startOfMonth();
        $linhas = DB::select(<<<'SQL'
            with periodo as (
              select cast(? as date) as inicio, cast(? as date) as fim, cast(? as date) as inicio_das_faixas
            ),
            producao as (
              select a.profissional_id, a.data, count(*) as atendimentos,
                coalesce(sum(a.valor) filter (where a.forma_pagamento is not null), 0) + coalesce(sum(a.valor_plano), 0) as servicos,
                coalesce(sum(a.caixinha) filter (where a.forma_pagamento is not null), 0) as caixinha
              from atendimentos a, periodo p
              where a.data between p.inicio_das_faixas and p.fim
              group by a.profissional_id, a.data
            ),
            acumulado as (
              select pr.*,
                sum(pr.atendimentos) over (
                  partition by pr.profissional_id, date_trunc(case when r.periodo = 'mensal' then 'month' else 'week' end, pr.data)
                  order by pr.data
                ) as atendimentos_do_periodo
              from producao pr
              left join regras_comissao r on r.profissional_id = pr.profissional_id
            ),
            servicos as (
              select ac.profissional_id, sum(ac.atendimentos) as atendimentos, sum(ac.servicos) as servicos,
                sum(ac.caixinha) as caixinha, coalesce(sum(round(ac.servicos * f.percentual / 100, 2)), 0) as comissao
              from acumulado ac
              left join lateral (
                select fx.percentual from regras_comissao_faixas fx
                where fx.profissional_id = ac.profissional_id and fx.a_partir_de <= ac.atendimentos_do_periodo
                order by fx.a_partir_de desc limit 1
              ) f on true, periodo p
              where ac.data >= p.inicio
              group by ac.profissional_id
            ),
            produtos as (
              select vd.vendedor_id as profissional_id, sum(vd.comissao_valor) as comissao
              from vendas vd, periodo p
              where vd.vendedor_id is not null and vd.data between p.inicio and p.fim
              group by vd.vendedor_id
            ),
            vales as (
              select d.profissional_id, sum(d.valor) as vales
              from despesas d, periodo p
              where d.profissional_id is not null and d.descontar_da_comissao and d.data between p.inicio and p.fim
              group by d.profissional_id
            ),
            quem as (
              select profissional_id from servicos union select profissional_id from produtos union select profissional_id from vales
              union select pf.id from profissionais pf, periodo p
              where pf.ativo and pf.salario_fixo is not null and cast(pf.criado_em as date) <= p.fim
            )
            select pf.id, pf.nome,
              coalesce(s.atendimentos, 0) as atendimentos, coalesce(s.servicos, 0) as servicos,
              coalesce(s.comissao, 0) as comissao_servicos, coalesce(pr.comissao, 0) as comissao_produtos,
              coalesce(s.caixinha, 0) as caixinha, coalesce(v.vales, 0) as vales,
              case when pf.ativo then coalesce(pf.salario_fixo, 0) else 0 end as salario
            from quem q
            join profissionais pf on pf.id = q.profissional_id
            left join servicos s on s.profissional_id = q.profissional_id
            left join produtos pr on pr.profissional_id = q.profissional_id
            left join vales v on v.profissional_id = q.profissional_id
            order by pf.nome
            SQL, [
            $inicio->toDateString(),
            $inicio->endOfMonth()->toDateString(),
            // A faixa da comissão conta desde o começo da semana do dia 1 (regra semanal).
            $inicio->startOfWeek(CarbonImmutable::MONDAY)->toDateString(),
        ]);

        $acertos = [];

        foreach ($linhas as $linha) {
            if ($linha instanceof stdClass) {
                $acertos[] = self::acerto($linha);
            }
        }

        usort($acertos, fn (AcertoDoBarbeiroData $a, AcertoDoBarbeiroData $b): int => $b->aReceberCentavos <=> $a->aReceberCentavos);

        return $acertos;
    }

    private static function acerto(stdClass $linha): AcertoDoBarbeiroData
    {
        $comissaoServicos = Dinheiro::centavos(Coluna::texto($linha->comissao_servicos));
        $comissaoProdutos = Dinheiro::centavos(Coluna::texto($linha->comissao_produtos));
        $caixinha = Dinheiro::centavos(Coluna::texto($linha->caixinha));
        $vales = Dinheiro::centavos(Coluna::texto($linha->vales));
        $salario = Dinheiro::centavos(Coluna::texto($linha->salario));

        return new AcertoDoBarbeiroData(
            id: Coluna::texto($linha->id),
            nome: Coluna::texto($linha->nome),
            atendimentos: Coluna::inteiro($linha->atendimentos),
            servicosCentavos: Dinheiro::centavos(Coluna::texto($linha->servicos)),
            comissaoServicosCentavos: $comissaoServicos,
            comissaoProdutosCentavos: $comissaoProdutos,
            caixinhaCentavos: $caixinha,
            valesCentavos: $vales,
            aReceberCentavos: $salario + $comissaoServicos + $comissaoProdutos + $caixinha - $vales,
            salarioCentavos: $salario,
        );
    }
}
