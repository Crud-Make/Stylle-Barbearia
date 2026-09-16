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
        Schema::create('caixas', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->date('data')->unique()->comment('Um caixa por dia: abrir de novo devolve o mesmo.');
            $table->decimal('valor_abertura', 10, 2)->comment('Fundo de troco em dinheiro na abertura.');
            $table->foreignId('aberto_por')->constrained('users');
            $table->timestampTz('aberto_em', 6)->useCurrent();
            $table->decimal('valor_contado', 10, 2)->nullable()->comment('Dinheiro contado na gaveta no fechamento.');
            $table->text('observacao_fechamento')->nullable();
            $table->foreignId('fechado_por')->nullable()->constrained('users');
            $table->timestampTz('fechado_em', 6)->nullable();

            $table->index('aberto_por', 'caixas_aberto_por_idx');
            $table->index('fechado_por', 'caixas_fechado_por_idx');
            $table->comment('Abertura e fechamento do caixa de cada dia.');
        });

        DB::statement('alter table caixas add constraint caixas_valor_abertura_check check (valor_abertura >= 0)');
        DB::statement('alter table caixas add constraint caixas_valor_contado_check check (valor_contado is null or valor_contado >= 0)');
        DB::statement('alter table caixas add constraint caixas_fechamento_completo_check check ((fechado_em is null) = (fechado_por is null) and (fechado_em is null) = (valor_contado is null))');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caixas');
    }
};
