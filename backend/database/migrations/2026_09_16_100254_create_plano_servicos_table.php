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
        Schema::create('plano_servicos', function (Blueprint $table) {
            $table->foreignUuid('plano_id')->constrained('planos')->cascadeOnDelete();
            $table->foreignUuid('servico_id')->constrained('servicos')->cascadeOnDelete();

            $table->primary(['plano_id', 'servico_id']);
            $table->index('servico_id', 'plano_servicos_servico_idx');
            $table->comment('Serviços que cada plano cobre.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plano_servicos');
    }
};
