<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * O almoço deixa de ser fixo na jornada: o barbeiro almoça quando tiver vaga, e a agenda não trava.
     */
    public function up(): void
    {
        Schema::table('horarios_trabalho', function (Blueprint $table) {
            $table->dropColumn(['almoco_inicio', 'almoco_fim']);
        });

        DB::statement("comment on table horarios_trabalho is 'Jornada semanal de cada profissional.'");
    }

    public function down(): void
    {
        Schema::table('horarios_trabalho', function (Blueprint $table) {
            $table->time('almoco_inicio', 6)->nullable();
            $table->time('almoco_fim', 6)->nullable();
        });

        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_almoco_completo check ((almoco_inicio is null) = (almoco_fim is null))');
        DB::statement('alter table horarios_trabalho add constraint horarios_trabalho_almoco_fim_depois_do_inicio check (almoco_fim > almoco_inicio)');
        DB::statement("comment on table horarios_trabalho is 'Jornada semanal de cada profissional, com almoço opcional.'");
    }
};
