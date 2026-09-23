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
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fechamentos_mensais', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->date('mes')->unique()->comment('Dia 1 do mês fechado: um fechamento por mês, fechar de novo devolve o mesmo.');
            $table->integer('atendimentos')->comment('Atendimentos lançados no mês, com os cortes de plano e combo.');
            $table->decimal('servicos', 10, 2)->comment('Serviços pagos no mês, sem a caixinha.');
            $table->decimal('caixinha', 10, 2);
            $table->decimal('vendas', 10, 2)->comment('Loja, expositor e combos vendidos.');
            $table->decimal('entradas_pix', 10, 2);
            $table->decimal('entradas_dinheiro', 10, 2);
            $table->decimal('entradas_cartao', 10, 2);
            $table->decimal('comissoes', 10, 2);
            $table->decimal('saidas', 10, 2);
            $table->decimal('lucro', 10, 2)->comment('Serviços + vendas − comissões − saídas; pode ser negativo.');
            $table->text('observacao')->nullable();
            $table->foreignId('fechado_por')->constrained('users')->restrictOnDelete();
            $table->timestampTz('fechado_em', 6)->useCurrent();

            $table->index('fechado_por', 'fechamentos_mensais_fechado_por_idx');
            $table->comment('Fechamento do mês do financeiro: os totais gravados quando o dono fecha.');
        });

        DB::statement('alter table fechamentos_mensais add constraint fechamentos_mensais_mes_dia_1_check check (extract(day from mes) = 1)');
        DB::statement('alter table fechamentos_mensais add constraint fechamentos_mensais_valores_check check (atendimentos >= 0 and servicos >= 0 and caixinha >= 0 and vendas >= 0 and entradas_pix >= 0 and entradas_dinheiro >= 0 and entradas_cartao >= 0 and comissoes >= 0 and saidas >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fechamentos_mensais');
    }
};
