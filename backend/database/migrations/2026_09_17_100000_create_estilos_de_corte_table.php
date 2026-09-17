<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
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
        Schema::create('estilos_de_corte', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->string('nome', 80)->unique();
            $table->string('descricao', 300)->nullable();
            $table->enum('categoria', ['degrade', 'social', 'moderno', 'infantil', 'barba']);
            $table->foreignUuid('servico_id')->constrained('servicos')->restrictOnDelete();
            $table->string('foto_path')->nullable()->comment('Caminho da foto no disco de fotos (filesystems.fotos).');
            $table->boolean('ativo')->default(true);
            $table->timestampsTz();

            $table->index(['ativo', 'categoria', 'nome'], 'estilos_de_corte_vitrine_idx');
            $table->index('servico_id', 'estilos_de_corte_servico_idx');
            $table->comment('Cardápio de cortes: estilos com foto que o cliente escolhe, cada um ligado a um serviço.');
        });

        Schema::table('agendamentos', function (Blueprint $table) {
            $table->foreignUuid('estilo_de_corte_id')->nullable()->constrained('estilos_de_corte')->nullOnDelete();
            $table->index('estilo_de_corte_id', 'agendamentos_estilo_de_corte_idx');
        });

        DB::statement("comment on column agendamentos.estilo_de_corte_id is 'Corte do cardápio escolhido pelo cliente para este horário.'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agendamentos', function (Blueprint $table) {
            $table->dropIndex('agendamentos_estilo_de_corte_idx');
            $table->dropConstrainedForeignId('estilo_de_corte_id');
        });

        Schema::dropIfExists('estilos_de_corte');
    }
};
