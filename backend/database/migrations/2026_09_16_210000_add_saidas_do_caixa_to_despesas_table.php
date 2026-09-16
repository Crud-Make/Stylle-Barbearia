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
        Schema::table('despesas', function (Blueprint $table) {
            $table->enum('categoria', ['contas', 'produtos', 'vale', 'outros'])->default('outros');
            $table->enum('forma_pagamento', ['pix', 'dinheiro', 'cartao'])->default('dinheiro');
            $table->foreignUuid('caixa_id')->nullable()->comment('Caixa do dia em que a saída foi registrada.')->constrained('caixas')->nullOnDelete();
            $table->foreignId('registrado_por')->nullable()->constrained('users');
            $table->uuid('chave_idempotencia')->nullable()->unique()->comment('Gerada pelo formulário: o duplo envio não duplica a saída.');

            $table->index('caixa_id', 'despesas_caixa_id_idx');
            $table->index('registrado_por', 'despesas_registrado_por_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('despesas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('caixa_id');
            $table->dropConstrainedForeignId('registrado_por');
            $table->dropColumn(['categoria', 'forma_pagamento', 'chave_idempotencia']);
        });
    }
};
