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
        Schema::create('vendas', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('produto_id')->constrained('produtos');
            $table->foreignUuid('vendedor_id')->nullable()->comment('Null no expositor.')->constrained('profissionais');
            $table->foreignUuid('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->integer('quantidade')->default(1);
            $table->decimal('valor_total', 10, 2);
            $table->decimal('comissao_valor', 10, 2)->default(0);
            $table->enum('forma_pagamento', ['pix', 'dinheiro', 'cartao'])->nullable();
            $table->text('observacao')->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index('data', 'vendas_data_idx');
            $table->index(['vendedor_id', 'data'], 'vendas_vendedor_data_idx');
            $table->index('produto_id', 'vendas_produto_idx');
            $table->index('cliente_id', 'vendas_cliente_idx');
            $table->comment('Vendas de produto (com vendedor) e do expositor.');
        });

        DB::statement('alter table vendas add constraint vendas_quantidade_check check (quantidade > 0)');
        DB::statement('alter table vendas add constraint vendas_valor_total_check check (valor_total >= 0)');
        DB::statement('alter table vendas add constraint vendas_comissao_valor_check check (comissao_valor >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};
