<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Os cortes de combo lançados antes dos planos mensais (05/10) ficaram com valor_plano = 0 e o
     * serviço do combo a R$ 0. Passam a valer a parte deles no plano, como os novos (valor pago ÷ usos,
     * docs/negocio.md 05/10), para o faturado e a comissão do mês não misturarem as duas contas. Só os
     * usos de combo (sem servico_id) e só o que ainda está zerado: rodar de novo não muda nada.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            with parte as (
              select u.atendimento_id, s.plano_id, round(s.valor_pago / p.quantidade_usos, 2) as valor
              from assinatura_usos u
              join assinaturas s on s.id = u.assinatura_id
              join planos p on p.id = s.plano_id
              where u.atendimento_id is not null and u.servico_id is null
            )
            update atendimento_servicos ats set preco = parte.valor
            from parte
            where ats.atendimento_id = parte.atendimento_id and ats.preco = 0
              and exists (select 1 from plano_servicos ps where ps.plano_id = parte.plano_id and ps.servico_id = ats.servico_id)
            SQL);

        DB::statement(<<<'SQL'
            with parte as (
              select u.atendimento_id, sum(round(s.valor_pago / p.quantidade_usos, 2)) as valor
              from assinatura_usos u
              join assinaturas s on s.id = u.assinatura_id
              join planos p on p.id = s.plano_id
              where u.atendimento_id is not null and u.servico_id is null
              group by u.atendimento_id
            )
            update atendimentos a set valor_plano = parte.valor
            from parte
            where a.id = parte.atendimento_id and a.valor_plano = 0
            SQL);
    }

    /**
     * Sem volta: depois de preenchido, não há como separar o corte antigo do novo. A coluna sai no down
     * da migration dos planos mensais.
     */
    public function down(): void {}
};
