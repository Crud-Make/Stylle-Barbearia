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
        Schema::create('atendimentos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('agendamento_id')->nullable()->unique()->constrained('agendamentos')->nullOnDelete();
            $table->foreignUuid('profissional_id')->constrained('profissionais');
            $table->foreignUuid('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->time('hora', 6)->nullable();
            $table->decimal('valor', 10, 2)->comment('Total cobrado pelos serviços.');
            $table->enum('forma_pagamento', ['pix', 'dinheiro', 'cartao'])->nullable()->comment('Null quando o corte sai de um plano.');
            $table->decimal('caixinha', 10, 2)->default(0);
            $table->text('observacao')->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['profissional_id', 'data'], 'atendimentos_profissional_data_idx');
            $table->index('data', 'atendimentos_data_idx');
            $table->index('cliente_id', 'atendimentos_cliente_idx');
            $table->comment('Atendimentos fechados no caixa.');
        });

        DB::statement('alter table atendimentos add constraint atendimentos_valor_check check (valor >= 0)');
        DB::statement('alter table atendimentos add constraint atendimentos_caixinha_check check (caixinha >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atendimentos');
    }
};
