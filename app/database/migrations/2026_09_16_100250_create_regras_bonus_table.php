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
        Schema::create('regras_bonus', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->constrained('profissionais')->cascadeOnDelete();
            $table->enum('periodo', ['semanal', 'mensal'])->default('semanal');
            $table->decimal('valor', 10, 2);
            $table->integer('min_atendimentos')->default(0);
            $table->integer('min_produtos')->default(0);
            $table->integer('min_combos')->default(0);
            $table->integer('min_extras')->default(0);
            $table->boolean('ativo')->default(false)->comment('Regra ainda não confirmada pelo dono.');

            $table->index('profissional_id', 'regras_bonus_profissional_idx');
            $table->comment('Bônus em dinheiro ao bater um pacote de metas no período.');
        });

        DB::statement('alter table regras_bonus add constraint regras_bonus_valor_check check (valor > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regras_bonus');
    }
};
