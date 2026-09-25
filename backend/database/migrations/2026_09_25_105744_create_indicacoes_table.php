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
        Schema::create('indicacoes', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('cliente_id')->comment('Quem indicou.')->constrained('clientes')->cascadeOnDelete();
            $table->string('indicado_nome')->comment('Quem foi indicado, como foi digitado.');
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->uuid('chave_idempotencia')->unique()->comment('Gerada pelo formulário: o duplo envio não duplica a indicação.');
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['cliente_id', 'data'], 'indicacoes_cliente_data_idx');
            $table->index('data', 'indicacoes_data_idx');
            $table->index('registrado_por', 'indicacoes_registrado_por_idx');
            $table->comment('Indicações de clientes: cada uma vale 10 pontos no ranking.');
        });

        DB::statement("alter table indicacoes add constraint indicacoes_indicado_nome_check check (btrim(indicado_nome) <> '')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicacoes');
    }
};
