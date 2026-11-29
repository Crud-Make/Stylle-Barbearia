<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Pagamento no link de agendamento (docs/features/link-com-pagamento.md, 03/11).
 *
 * O horário marcado pelo link fica "aguardando_pagamento" até o Pix cair, guardado até
 * reservado_ate. Enquanto aguarda, ocupa a agenda como um horário marcado (exclusão
 * agendamentos_sem_conflito). Quem libera a reserva vencida é a Action ExpirarReservasVencidas.
 * Os avisos do gateway ficam gravados uma vez só por cobrança e evento.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->trocarSituacoes(['agendado', 'atendido', 'faltou', 'cancelado', 'aguardando_pagamento'], ['agendado', 'atendido', 'aguardando_pagamento']);

        Schema::table('agendamentos', function (Blueprint $table) {
            $table->timestampTz('reservado_ate', 6)->nullable()->comment('Até quando o horário fica guardado esperando o Pix; null fora do aguardando_pagamento.');
        });
        DB::statement("alter table agendamentos add constraint agendamentos_reserva_check check ((status = 'aguardando_pagamento') = (reservado_ate is not null))");

        Schema::create('pagamentos_do_link', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('agendamento_id')->unique('pagamentos_do_link_agendamento_unique')->constrained('agendamentos')->restrictOnDelete();
            $table->string('gateway', 30)->comment('Quem gera e recebe o Pix (config pagamentos.gateway).');
            $table->string('cobranca_id', 120)->nullable()->unique('pagamentos_do_link_cobranca_unique')->comment('Id da cobrança no gateway; null até o Pix ser gerado.');
            $table->decimal('valor', 10, 2);
            $table->enum('status', ['pendente', 'pago', 'expirado', 'pago_sem_horario', 'falhou'])->default('pendente');
            $table->text('pix_copia_e_cola')->nullable();
            $table->text('pix_qr_code')->nullable()->comment('Imagem do QR em base64, como o gateway devolve.');
            $table->timestampTz('expira_em', 6);
            $table->timestampTz('pago_em', 6)->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['status', 'expira_em'], 'pagamentos_do_link_status_expira_idx');
            $table->comment('Pix cobrado pelo link de agendamento: um por horário.');
        });
        DB::statement('alter table pagamentos_do_link add constraint pagamentos_do_link_valor_check check (valor > 0)');
        DB::statement("alter table pagamentos_do_link add constraint pagamentos_do_link_pago_check check ((status in ('pago', 'pago_sem_horario')) = (pago_em is not null))");

        Schema::create('eventos_de_pagamento', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->string('gateway', 30);
            $table->string('cobranca_id', 120);
            $table->string('evento', 60);
            $table->jsonb('payload');
            $table->timestampTz('recebido_em', 6)->useCurrent();

            $table->unique(['gateway', 'cobranca_id', 'evento'], 'eventos_de_pagamento_unico');
            $table->comment('Avisos recebidos do gateway, um por cobrança e evento (reenvio não duplica).');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_de_pagamento');
        Schema::dropIfExists('pagamentos_do_link');

        DB::statement('alter table agendamentos drop constraint agendamentos_reserva_check');
        DB::table('agendamentos')->where('status', 'aguardando_pagamento')->update(['status' => 'cancelado']);
        Schema::table('agendamentos', function (Blueprint $table) {
            $table->dropColumn('reservado_ate');
        });

        $this->trocarSituacoes(['agendado', 'atendido', 'faltou', 'cancelado'], ['agendado', 'atendido']);
    }

    /**
     * Recria a check do status (mesma sintaxe "in (...)" do Blueprint, que o ModelosTest reconhece) e a
     * exclusão com as situações que ocupam a agenda.
     *
     * @param  list<string>  $situacoes
     * @param  list<string>  $queOcupam
     */
    private function trocarSituacoes(array $situacoes, array $queOcupam): void
    {
        $lista = fn (array $valores): string => implode(', ', array_map(fn (string $valor): string => "'{$valor}'", $valores));

        DB::statement('alter table agendamentos drop constraint agendamentos_status_check');
        DB::statement("alter table agendamentos add constraint agendamentos_status_check check (status in ({$lista($situacoes)}))");
        DB::statement('alter table agendamentos drop constraint agendamentos_sem_conflito');
        DB::statement("alter table agendamentos add constraint agendamentos_sem_conflito exclude using gist (profissional_id with =, tstzrange(inicio, fim) with &&) where (status in ({$lista($queOcupam)}))");
        DB::statement("comment on constraint agendamentos_sem_conflito on agendamentos is 'Impede dois horários sobrepostos para o mesmo profissional.'");
    }
};
