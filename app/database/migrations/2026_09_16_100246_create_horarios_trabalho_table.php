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
        Schema::create('horarios_trabalho', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->constrained('profissionais')->cascadeOnDelete();
            $table->smallInteger('dia_semana')->comment('0 = domingo, como extract(dow).');
            $table->time('inicio', 6);
            $table->time('fim', 6);
            $table->time('almoco_inicio', 6)->nullable();
            $table->time('almoco_fim', 6)->nullable();

            $table->unique(['profissional_id', 'dia_semana']);
            $table->comment('Jornada semanal de cada profissional, com almoço opcional.');
        });

        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_dia_semana_check check (dia_semana between 0 and 6)');
        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_fim_depois_do_inicio check (fim > inicio)');
        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_almoco_completo check ((almoco_inicio is null) = (almoco_fim is null))');
        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_almoco_fim_depois_do_inicio check (almoco_fim > almoco_inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_trabalho');
    }
};
