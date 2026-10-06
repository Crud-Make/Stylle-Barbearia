<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Planos mensais (docs/negocio.md, 05/10): Plano Master R$ 200 com 4 cabelos e 4 barbas, Plano
     * Premium R$ 110 com 2 cabelos e 2 barbas, válidos por 30 dias. O saldo é por serviço
     * (plano_servicos.quantidade) e cada uso diz qual serviço gastou (assinatura_usos.servico_id). O corte
     * do plano passa a valer preço ÷ usos (atendimentos.valor_plano).
     */
    public function up(): void
    {
        Schema::table('planos', function (Blueprint $table) {
            $table->enum('tipo', ['combo', 'mensal'])->default('combo')->comment('combo: um saldo só, com as vantagens do Clube; mensal: saldo por serviço.');
        });

        Schema::table('plano_servicos', function (Blueprint $table) {
            $table->integer('quantidade')->nullable()->comment('Usos deste serviço no plano mensal; null = conta no saldo único do combo.');
        });
        DB::statement('alter table plano_servicos add constraint plano_servicos_quantidade_check check (quantidade > 0)');

        Schema::table('assinatura_usos', function (Blueprint $table) {
            $table->foreignUuid('servico_id')->nullable()->comment('Serviço que o uso gastou (plano mensal).')
                ->constrained('servicos')->nullOnDelete();
            $table->index('servico_id', 'assinatura_usos_servico_idx');
            // Corte + barba do plano mensal no mesmo atendimento são dois usos: a trava passa a ser um
            // uso por atendimento e serviço (o combo, sem serviço, segue com um por atendimento).
            $table->dropUnique('assinatura_usos_atendimento_id_unique');
            $table->index('atendimento_id', 'assinatura_usos_atendimento_idx');
        });
        DB::statement('create unique index assinatura_usos_atendimento_servico_unique on assinatura_usos (atendimento_id, servico_id) nulls not distinct where atendimento_id is not null');

        // O corte do plano vale a parte dele no plano (preço ÷ usos): conta no faturado e na comissão,
        // mas não nas entradas do caixa, que seguem com o valor pago.
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->decimal('valor_plano', 10, 2)->default(0)->comment('Parte do plano nos serviços do plano usados (preço do plano ÷ usos). Não entra no caixa.');
        });
        DB::statement('alter table atendimentos add constraint atendimentos_valor_plano_check check (valor_plano >= 0)');

        $this->criarPlanos();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('planos')->whereIn('nome', ['Plano Master', 'Plano Premium'])->delete();
        Schema::table('atendimentos', fn (Blueprint $table) => $table->dropColumn('valor_plano'));

        DB::statement('drop index assinatura_usos_atendimento_servico_unique');
        Schema::table('assinatura_usos', function (Blueprint $table) {
            $table->dropIndex('assinatura_usos_atendimento_idx');
            $table->unique('atendimento_id', 'assinatura_usos_atendimento_id_unique');
            $table->dropIndex('assinatura_usos_servico_idx');
            $table->dropConstrainedForeignId('servico_id');
        });
        Schema::table('plano_servicos', fn (Blueprint $table) => $table->dropColumn('quantidade'));
        Schema::table('planos', fn (Blueprint $table) => $table->dropColumn('tipo'));
    }

    private function criarPlanos(): void
    {
        foreach ([['Plano Master', '200.00', 4], ['Plano Premium', '110.00', 2]] as [$nome, $preco, $porServico]) {
            $id = DB::table('planos')->insertGetId(
                ['nome' => $nome, 'preco' => $preco, 'quantidade_usos' => $porServico * 2, 'validade_dias' => 30, 'ativo' => true, 'tipo' => 'mensal'],
                'id',
            );

            foreach (['Cabelo', 'Barba'] as $servico) {
                $servicoId = DB::table('servicos')->whereRaw('lower(nome) = lower(?)', [$servico])->value('id');

                if ($servicoId !== null) {
                    DB::table('plano_servicos')->insert(['plano_id' => $id, 'servico_id' => $servicoId, 'quantidade' => $porServico]);
                }
            }
        }
    }
};
