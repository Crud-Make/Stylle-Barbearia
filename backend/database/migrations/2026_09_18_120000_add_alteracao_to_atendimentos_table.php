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
            $table->foreignId('alterado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('alterado_em')->nullable();
            $table->index('alterado_por', 'atendimentos_alterado_por_idx');
        });

        DB::statement("comment on column atendimentos.alterado_por is 'Quem alterou o lançamento por último (canetinha do caixa, só com o caixa do dia aberto).'");
        DB::statement("comment on column atendimentos.alterado_em is 'Quando foi a última alteração do lançamento.'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atendimentos', function (Blueprint $table) {
            $table->dropIndex('atendimentos_alterado_por_idx');
            $table->dropConstrainedForeignId('alterado_por');
            $table->dropColumn('alterado_em');
        });
    }
};
