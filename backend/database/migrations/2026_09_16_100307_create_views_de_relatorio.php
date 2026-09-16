<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Views de leitura para relatórios: comissões por período, saldo das assinaturas e fiados em aberto.
 *
 * Sem "security_invoker": não há RLS no banco, a autorização é do Laravel.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            create view v_comissoes as
            with producao as (
              select
                a.profissional_id,
                coalesce(r.periodo, 'semanal') as periodo,
                date_trunc(
                  case when r.periodo = 'mensal' then 'month' else 'week' end,
                  a.data::timestamp
                )::date as periodo_inicio,
                count(*) as atendimentos,
                sum(a.valor) as faturamento_servicos,
                sum(a.caixinha) as caixinha
              from atendimentos a
              left join regras_comissao r using (profissional_id)
              group by 1, 2, 3
            )
            select
              p.id as profissional_id,
              p.nome,
              x.periodo,
              x.periodo_inicio,
              x.atendimentos,
              x.faturamento_servicos,
              f.percentual as comissao_percentual,
              round(x.faturamento_servicos * coalesce(f.percentual, 0) / 100, 2) as comissao_servicos,
              coalesce(v.vendas_produtos, 0) as vendas_produtos,
              coalesce(v.comissao_produtos, 0) as comissao_produtos,
              x.caixinha,
              coalesce(d.descontos, 0) as descontos,
              round(x.faturamento_servicos * coalesce(f.percentual, 0) / 100, 2)
                + coalesce(v.comissao_produtos, 0) + x.caixinha - coalesce(d.descontos, 0) as total_a_receber
            from producao x
            join profissionais p on p.id = x.profissional_id
            left join lateral (
              select fx.percentual
              from regras_comissao_faixas fx
              where fx.profissional_id = x.profissional_id and fx.a_partir_de <= x.atendimentos
              order by fx.a_partir_de desc
              limit 1
            ) f on true
            left join lateral (
              select sum(vd.valor_total) as vendas_produtos, sum(vd.comissao_valor) as comissao_produtos
              from vendas vd
              where vd.vendedor_id = x.profissional_id
                and date_trunc(case when x.periodo = 'mensal' then 'month' else 'week' end, vd.data::timestamp)::date
                  = x.periodo_inicio
            ) v on true
            left join lateral (
              select sum(de.valor) as descontos
              from despesas de
              where de.profissional_id = x.profissional_id
                and de.descontar_da_comissao
                and date_trunc(case when x.periodo = 'mensal' then 'month' else 'week' end, de.data::timestamp)::date
                  = x.periodo_inicio
            ) d on true
            SQL);
        DB::statement("comment on view v_comissoes is 'Produção e comissão por profissional em cada período da sua regra (semana ou mês).'");

        DB::statement(<<<'SQL'
            create view v_assinaturas as
            select
              s.id,
              s.cliente_id,
              c.nome as cliente,
              pl.nome as plano,
              s.inicio,
              s.fim,
              pl.quantidade_usos,
              count(u.id) as usos,
              pl.quantidade_usos - count(u.id) as usos_restantes,
              count(u.id) filter (where u.data > s.fim) as usos_fora_da_validade,
              case
                when count(u.id) >= pl.quantidade_usos then 'esgotada'
                when current_date > s.fim then 'vencida'
                else 'ativa'
              end as situacao
            from assinaturas s
            join planos pl on pl.id = s.plano_id
            join clientes c on c.id = s.cliente_id
            left join assinatura_usos u on u.assinatura_id = s.id
            group by s.id, c.id, pl.id
            SQL);
        DB::statement("comment on view v_assinaturas is 'Saldo de usos e situação (ativa, vencida, esgotada) de cada assinatura.'");

        DB::statement(<<<'SQL'
            create view v_fiados_abertos as
            select c.id as cliente_id, c.nome as cliente, count(*) as lancamentos, sum(f.valor) as total, min(f.data) as desde
            from fiados f
            join clientes c on c.id = f.cliente_id
            where f.quitado_em is null
            group by c.id
            SQL);
        DB::statement("comment on view v_fiados_abertos is 'Total em aberto por cliente.'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('drop view if exists v_fiados_abertos');
        DB::statement('drop view if exists v_assinaturas');
        DB::statement('drop view if exists v_comissoes');
    }
};
