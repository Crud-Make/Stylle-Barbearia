<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Combos do "Clube de Vantagens" (foto do Luan, 18/09): Master 4 cabelos ou 4 barbas por R$ 100,
     * Premium 2 cabelos ou 2 barbas por R$ 55, sem validade (vale até usar), sobrancelha grátis uma
     * vez por combo. Os planos antigos da planilha saem de venda; quem já tinha segue com o saldo.
     */
    public function up(): void
    {
        // drop not null direto: a view v_assinaturas depende de "fim" e barra o ->change() (que recria
        // o tipo). Ela já trata fim null como ativa (current_date > null não é verdadeiro).
        DB::statement('alter table planos alter column validade_dias drop not null');
        DB::statement("comment on column planos.validade_dias is 'Dias de validade depois da compra; null = vale até usar tudo.'");
        DB::statement('alter table assinaturas alter column fim drop not null');
        DB::statement("comment on column assinaturas.fim is 'Último dia de uso; null = sem validade.'");

        Schema::table('assinaturas', function (Blueprint $table) {
            $table->uuid('chave_idempotencia')->nullable()->unique('assinaturas_chave_idempotencia_unique')
                ->comment('Gerada pela tela: o duplo clique não vende o combo duas vezes.');
            $table->uuid('sobrancelha_atendimento_id')->nullable()
                ->comment('Atendimento em que a sobrancelha grátis do combo foi usada.');
            $table->foreign('sobrancelha_atendimento_id')->references('id')->on('atendimentos')->nullOnDelete();
            $table->index('sobrancelha_atendimento_id', 'assinaturas_sobrancelha_atendimento_idx');
        });

        DB::table('planos')->update(['ativo' => false]);
        $this->criarCombos();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('planos')->where('nome', 'like', 'Combo %')->delete();
        DB::table('planos')->update(['ativo' => true]);

        Schema::table('assinaturas', function (Blueprint $table) {
            $table->dropIndex('assinaturas_sobrancelha_atendimento_idx');
            $table->dropConstrainedForeignId('sobrancelha_atendimento_id');
            $table->dropUnique('assinaturas_chave_idempotencia_unique');
            $table->dropColumn('chave_idempotencia');
        });
        DB::statement('update assinaturas set fim = inicio + 30 where fim is null');
        DB::statement('alter table assinaturas alter column fim set not null');
        DB::statement('update planos set validade_dias = 30 where validade_dias is null');
        DB::statement('alter table planos alter column validade_dias set not null');
    }

    private function criarCombos(): void
    {
        $combos = [
            ['Combo Master · Cabelo', '100.00', 4, 'Cabelo'],
            ['Combo Master · Barba', '100.00', 4, 'Barba'],
            ['Combo Premium · Cabelo', '55.00', 2, 'Cabelo'],
            ['Combo Premium · Barba', '55.00', 2, 'Barba'],
        ];

        foreach ($combos as [$nome, $preco, $usos, $servico]) {
            $id = DB::table('planos')->insertGetId(
                ['nome' => $nome, 'preco' => $preco, 'quantidade_usos' => $usos, 'validade_dias' => null, 'ativo' => true],
                'id',
            );
            $servicoId = DB::table('servicos')->whereRaw('lower(nome) = lower(?)', [$servico])->value('id');

            if ($servicoId !== null) {
                DB::table('plano_servicos')->insert(['plano_id' => $id, 'servico_id' => $servicoId]);
            }
        }
    }
};
