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
        Schema::create('bloqueios_agenda', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->constrained('profissionais')->cascadeOnDelete();
            $table->timestampTz('inicio', 6);
            $table->timestampTz('fim', 6);
            $table->text('motivo')->nullable();

            $table->index(['profissional_id', 'inicio'], 'bloqueios_agenda_profissional_inicio_idx');
            $table->comment('Intervalos em que o profissional não aceita agendamento.');
        });

        DB::statement('alter table bloqueios_agenda add constraint bloqueios_agenda_fim_depois_do_inicio check (fim > inicio)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloqueios_agenda');
    }
};
