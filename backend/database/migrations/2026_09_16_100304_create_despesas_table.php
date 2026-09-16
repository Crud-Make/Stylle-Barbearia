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
        Schema::create('despesas', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->foreignUuid('profissional_id')->nullable()->comment('Null = despesa da barbearia.')->constrained('profissionais');
            $table->date('data')->default(new Expression('CURRENT_DATE'));
            $table->decimal('valor', 10, 2);
            $table->text('descricao')->nullable();
            $table->boolean('descontar_da_comissao')->default(false);
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->index(['profissional_id', 'data'], 'despesas_profissional_data_idx');
            $table->comment('Gastos da barbearia ou de um profissional.');
        });

        DB::statement('alter table despesas add constraint despesas_valor_check check (valor > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('despesas');
    }
};
