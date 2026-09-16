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
        Schema::create('fiados', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('cliente_id')->constrained('clientes');
            $table->decimal('valor', 10, 2);
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->text('descricao')->nullable();
            $table->date('quitado_em')->nullable();
            $table->enum('forma_pagamento_quitacao', ['pix', 'dinheiro', 'cartao'])->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index('cliente_id', 'fiados_cliente_idx');
            $table->comment('Débitos de clientes e a baixa quando pagos.');
        });

        DB::statement('alter table fiados add constraint fiados_valor_check check (valor > 0)');
        // Índice parcial: o Blueprint não alcança o "where".
        DB::statement('create index fiados_abertos_idx on fiados (cliente_id) where quitado_em is null');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fiados');
    }
};
