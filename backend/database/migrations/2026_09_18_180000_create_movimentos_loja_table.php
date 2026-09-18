<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Estoque da loja (Stally's Shop): o produto de revenda passa a poder ter estoque. Null continua
     * valendo "sem contagem" (a venda não baixa nem trava) até a primeira entrada.
     *
     * Toda quantidade é positiva; o tipo diz o sentido: entrada soma, saída e venda tiram.
     */
    public function up(): void
    {
        DB::statement('alter table produtos drop constraint produtos_estoque_do_expositor_check');
        DB::statement("alter table produtos add constraint produtos_estoque_do_expositor_check check (tipo <> 'expositor' or estoque is not null)");

        Schema::create('movimentos_loja', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('produto_id')->constrained('produtos')->restrictOnDelete();
            $table->enum('tipo', ['entrada', 'saida', 'venda']);
            $table->integer('quantidade')->comment('Sempre positiva: o tipo diz se soma (entrada) ou tira (saída, venda).');
            $table->foreignUuid('venda_id')->nullable()->constrained('vendas')->nullOnDelete();
            $table->text('motivo')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->uuid('chave_idempotencia')->nullable()->unique('movimentos_loja_chave_idempotencia_unique')
                ->comment('Gerada pela tela: o duplo clique não movimenta duas vezes.');
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['produto_id', 'criado_em'], 'movimentos_loja_produto_criado_em_idx');
            $table->index('criado_em', 'movimentos_loja_criado_em_idx');
            $table->index('venda_id', 'movimentos_loja_venda_idx');
            $table->index('registrado_por', 'movimentos_loja_registrado_por_idx');
            $table->comment('Entradas, saídas e vendas do estoque da loja (Stally\'s Shop).');
        });

        DB::statement('alter table movimentos_loja add constraint movimentos_loja_quantidade_check check (quantidade > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentos_loja');
        DB::statement("update produtos set estoque = null where tipo <> 'expositor'");
        DB::statement('alter table produtos drop constraint produtos_estoque_do_expositor_check');
        DB::statement("alter table produtos add constraint produtos_estoque_do_expositor_check check ((tipo = 'expositor') = (estoque is not null))");
    }
};
