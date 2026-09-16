<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('atendente_id')->constrained('profissionais');
            $table->foreignUuid('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['atendente_id', 'data'], 'avaliacoes_atendente_data_idx');
            $table->index('cliente_id', 'avaliacoes_cliente_idx');
            $table->comment('Avaliações coletadas pelas atendentes.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};
