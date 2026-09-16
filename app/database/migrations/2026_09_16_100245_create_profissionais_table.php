<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Equipe da barbearia: dono, atendentes e barbeiros.
 *
 * O acesso ao sistema passa pelo usuário vinculado (user_id); a autorização por papel
 * mora no Laravel (Policies/Gates), não no banco.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profissionais', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->text('nome');
            $table->enum('papel', ['dono', 'atendente', 'barbeiro']);
            $table->boolean('faz_atendimento')->default(false)->comment('Dono e barbeiros atendem; atendentes não.');
            $table->smallInteger('nivel')->nullable()->comment('Nível do barbeiro, de 1 a 3.');
            $table->boolean('ativo')->default(true);
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->comment('Equipe: dono, atendentes e barbeiros.');
        });

        DB::statement('alter table profissionais add constraint profissionais_nivel_check check (nivel between 1 and 3)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profissionais');
    }
};
