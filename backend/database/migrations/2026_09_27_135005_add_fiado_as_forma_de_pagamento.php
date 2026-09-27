<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fiado como forma de pagamento do atendimento (docs/negocio.md, 27/09).
 *
 * O enum App\Enums\FormaPagamento é um só para as cinco colunas (tests/Feature/Database/ModelosTest
 * confere enum × check), então todas passam a aceitar "fiado"; quem restringe o fiado ao atendimento
 * são os Form Requests. O fiado criado no caixa aponta para o atendimento que o gerou, e atendimento
 * fiado não tem caixinha (a caixinha é paga ao barbeiro no acerto, e fiado não entrou).
 */
return new class extends Migration
{
    /** Tabela => coluna com a forma de pagamento. */
    private const array COLUNAS = [
        'atendimentos' => 'forma_pagamento',
        'vendas' => 'forma_pagamento',
        'assinaturas' => 'forma_pagamento',
        'despesas' => 'forma_pagamento',
        'fiados' => 'forma_pagamento_quitacao',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->trocarFormas(['pix', 'dinheiro', 'cartao', 'fiado']);

        DB::statement("alter table atendimentos add constraint atendimentos_fiado_sem_caixinha_check check (forma_pagamento is distinct from 'fiado' or caixinha = 0)");

        Schema::table('fiados', function (Blueprint $table) {
            $table->foreignUuid('atendimento_id')->nullable()->unique('fiados_atendimento_unique')
                ->comment('Atendimento lançado no fiado que gerou a dívida; null nos fiados da planilha.')
                ->constrained('atendimentos')->restrictOnDelete();
            $table->foreignId('quitado_por')->nullable()->comment('Quem registrou o "Recebi".')->constrained('users')->nullOnDelete();

            $table->index('quitado_por', 'fiados_quitado_por_idx');
            $table->index('quitado_em', 'fiados_quitado_em_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fiados', function (Blueprint $table) {
            $table->dropForeign(['quitado_por']);
            $table->dropForeign(['atendimento_id']);
            $table->dropIndex('fiados_quitado_em_idx');
            $table->dropIndex('fiados_quitado_por_idx');
            $table->dropUnique('fiados_atendimento_unique');
            $table->dropColumn(['atendimento_id', 'quitado_por']);
        });

        DB::statement('alter table atendimentos drop constraint atendimentos_fiado_sem_caixinha_check');

        $this->trocarFormas(['pix', 'dinheiro', 'cartao']);
    }

    /**
     * Recria a check de cada coluna com a mesma sintaxe que o Blueprint usa para enum() ("in (...)"),
     * que o Postgres normaliza no formato que o ModelosTest reconhece como coluna enum.
     *
     * @param  list<string>  $formas
     */
    private function trocarFormas(array $formas): void
    {
        $valores = implode(', ', array_map(fn (string $forma): string => "'{$forma}'", $formas));

        foreach (self::COLUNAS as $tabela => $coluna) {
            $constraint = "{$tabela}_{$coluna}_check";

            DB::statement("alter table {$tabela} drop constraint {$constraint}");
            DB::statement("alter table {$tabela} add constraint {$constraint} check ({$coluna} in ({$valores}))");
        }
    }
};
