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
        // Necessária para a exclusão por uuid (=) combinada com faixa de horário (&&).
        DB::statement('create extension if not exists btree_gist');

        Schema::create('agendamentos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->constrained('profissionais');
            $table->foreignUuid('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->timestampTz('inicio', 6);
            $table->timestampTz('fim', 6);
            $table->enum('status', ['agendado', 'atendido', 'faltou', 'cancelado'])->default('agendado');
            $table->text('observacao')->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index('inicio', 'agendamentos_inicio_idx');
            $table->index(['profissional_id', 'inicio'], 'agendamentos_profissional_inicio_idx');
            $table->index('cliente_id', 'agendamentos_cliente_idx');
            $table->comment('Horários marcados na agenda de cada profissional.');
        });

        DB::statement('alter table agendamentos add constraint agendamentos_fim_depois_do_inicio check (fim > inicio)');
        DB::statement(<<<'SQL'
            alter table agendamentos add constraint agendamentos_sem_conflito exclude using gist (
                profissional_id with =,
                tstzrange(inicio, fim) with &&
            ) where (status in ('agendado', 'atendido'))
            SQL);
        DB::statement("comment on constraint agendamentos_sem_conflito on agendamentos is 'Impede dois horários sobrepostos para o mesmo profissional.'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
