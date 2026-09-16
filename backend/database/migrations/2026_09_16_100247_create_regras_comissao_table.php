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
        Schema::create('regras_comissao', function (Blueprint $table) {
            $table->foreignUuid('profissional_id')->primary()->constrained('profissionais')->cascadeOnDelete();
            $table->enum('periodo', ['semanal', 'mensal'])->default('semanal');

            $table->comment('Percentual sobre o faturamento em serviços. A faixa aplicada é a de maior "a_partir_de" que o total de atendimentos do período alcança.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regras_comissao');
    }
};
