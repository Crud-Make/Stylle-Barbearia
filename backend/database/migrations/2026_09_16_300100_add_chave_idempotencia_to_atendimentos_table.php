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
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->uuid('chave_idempotencia')->nullable()->unique('atendimentos_chave_idempotencia_unique')
                ->comment('Gerada pela tela ao abrir o formulário: o duplo clique não lança duas vezes.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->dropUnique('atendimentos_chave_idempotencia_unique');
            $table->dropColumn('chave_idempotencia');
        });
    }
};
