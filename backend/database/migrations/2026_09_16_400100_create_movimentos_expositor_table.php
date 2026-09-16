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
     *
     * Sinal da quantidade: entrada e saída guardam quantidade positiva; o ajuste guarda a diferença
     * com sinal (−2 quando sumiram duas latas). Uma coluna só, sem booleano de "negativo".
     */
    public function up(): void
    {
        Schema::create('movimentos_expositor', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('produto_id')->constrained('produtos')->restrictOnDelete();
            $table->enum('tipo', ['entrada', 'saida', 'ajuste']);
            $table->integer('quantidade')->comment('Positiva em entrada e saída; com sinal no ajuste.');
            $table->foreignUuid('venda_id')->nullable()->constrained('vendas')->nullOnDelete();
            $table->text('motivo')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users');
            $table->uuid('chave_idempotencia')->nullable()->unique('movimentos_expositor_chave_idempotencia_unique')
                ->comment('Gerada pela tela: o duplo clique não movimenta duas vezes.');
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['produto_id', 'criado_em'], 'movimentos_expositor_produto_criado_em_idx');
            $table->index('criado_em', 'movimentos_expositor_criado_em_idx');
            $table->index('venda_id', 'movimentos_expositor_venda_idx');
            $table->index('registrado_por', 'movimentos_expositor_registrado_por_idx');
            $table->comment('Entradas, saídas (vendas) e ajustes de contagem do estoque do expositor.');
        });

        DB::statement('alter table movimentos_expositor add constraint movimentos_expositor_quantidade_check check (quantidade <> 0)');
        DB::statement("alter table movimentos_expositor add constraint movimentos_expositor_sinal_check check (tipo = 'ajuste' or quantidade > 0)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentos_expositor');
    }
};
