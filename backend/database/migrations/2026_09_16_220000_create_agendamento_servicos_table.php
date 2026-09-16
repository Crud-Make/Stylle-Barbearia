<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agendamento_servicos', function (Blueprint $table) {
            $table->foreignUuid('agendamento_id')->constrained('agendamentos')->cascadeOnDelete();
            $table->foreignUuid('servico_id')->constrained('servicos');

            $table->primary(['agendamento_id', 'servico_id']);
            $table->index('servico_id', 'agendamento_servicos_servico_idx');
            $table->comment('Serviços pedidos em cada horário marcado; a soma das durações dá o fim.');
        });

        Schema::table('agendamentos', function (Blueprint $table) {
            $table->uuid('chave_idempotencia')->nullable()->unique()
                ->comment('Gerada pela tela ao abrir o formulário: o segundo envio devolve o mesmo horário.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendamentos', function (Blueprint $table) {
            $table->dropColumn('chave_idempotencia');
        });

        Schema::dropIfExists('agendamento_servicos');
    }
};
