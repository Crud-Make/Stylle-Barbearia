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
        Schema::create('assinaturas', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('plano_id')->constrained('planos');
            $table->foreignUuid('cliente_id')->constrained('clientes');
            $table->foreignUuid('vendedor_id')->nullable()->constrained('profissionais');
            $table->date('inicio');
            $table->date('fim');
            $table->decimal('valor_pago', 10, 2);
            $table->enum('forma_pagamento', ['pix', 'dinheiro', 'cartao'])->nullable();
            $table->text('observacao')->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index('plano_id', 'assinaturas_plano_idx');
            $table->index('cliente_id', 'assinaturas_cliente_idx');
            $table->index('vendedor_id', 'assinaturas_vendedor_idx');
            $table->comment('Plano vendido a um cliente, com validade.');
        });

        DB::statement('alter table assinaturas add constraint assinaturas_valor_pago_check check (valor_pago >= 0)');
        DB::statement('alter table assinaturas add constraint assinaturas_fim_depois_do_inicio check (fim >= inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assinaturas');
    }
};
