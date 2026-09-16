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
        Schema::create('regras_comissao_faixas', function (Blueprint $table) {
            $table->foreignUuid('profissional_id')->constrained('regras_comissao', 'profissional_id')->cascadeOnDelete();
            $table->integer('a_partir_de')->default(0)->comment('Total de atendimentos do período a partir do qual a faixa vale.');
            $table->decimal('percentual', 5, 2);

            $table->primary(['profissional_id', 'a_partir_de']);
            $table->comment('Faixas escalonadas da regra de comissão de serviço.');
        });

        DB::statement('alter table regras_comissao_faixas add constraint regras_comissao_faixas_a_partir_de_check check (a_partir_de >= 0)');
        DB::statement('alter table regras_comissao_faixas add constraint regras_comissao_faixas_percentual_check check (percentual between 0 and 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regras_comissao_faixas');
    }
};
