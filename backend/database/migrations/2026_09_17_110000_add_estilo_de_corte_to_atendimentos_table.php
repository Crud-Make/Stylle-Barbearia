<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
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
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->foreignUuid('estilo_de_corte_id')->nullable()->constrained('estilos_de_corte')->nullOnDelete();
            $table->index('estilo_de_corte_id', 'atendimentos_estilo_de_corte_idx');
        });

        DB::statement("comment on column atendimentos.estilo_de_corte_id is 'Corte do cardápio feito, escolhido no lançamento do caixa (cliente com ou sem horário).'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->dropIndex('atendimentos_estilo_de_corte_idx');
            $table->dropConstrainedForeignId('estilo_de_corte_id');
        });
    }
};
