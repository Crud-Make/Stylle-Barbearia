<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Inadimplente lançado à mão na tela (fora do caixa): a chave do formulário barra o duplo envio.
     */
    public function up(): void
    {
        Schema::table('fiados', function (Blueprint $table) {
            $table->uuid('chave_idempotencia')->nullable()->unique()->comment('Gerada pelo formulário de lançar: o duplo envio não duplica o débito.');
        });
    }

    public function down(): void
    {
        Schema::table('fiados', function (Blueprint $table) {
            $table->dropColumn('chave_idempotencia');
        });
    }
};
