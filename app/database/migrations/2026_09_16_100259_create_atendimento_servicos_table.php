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
        Schema::create('atendimento_servicos', function (Blueprint $table) {
            $table->foreignUuid('atendimento_id')->constrained('atendimentos')->cascadeOnDelete();
            $table->foreignUuid('servico_id')->constrained('servicos');
            $table->decimal('preco', 10, 2)->comment('Preço cobrado; pode diferir da tabela.');

            $table->primary(['atendimento_id', 'servico_id']);
            $table->index('servico_id', 'atendimento_servicos_servico_idx');
            $table->comment('Serviços feitos em cada atendimento.');
        });

        DB::statement('alter table atendimento_servicos add constraint atendimento_servicos_preco_check check (preco >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atendimento_servicos');
    }
};
