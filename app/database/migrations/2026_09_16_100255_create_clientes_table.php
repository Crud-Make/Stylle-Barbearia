<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->text('nome')->comment('Não é único: pode haver dois "Daniel".');
            $table->text('telefone')->nullable()->unique()->comment('E.164 (+5561999998888); opcional, mas não repete entre clientes.');
            $table->text('observacao')->nullable();
            $table->timestampTz('criado_em', 6)->useCurrent();

            $table->rawIndex('lower(nome)', 'clientes_nome_idx');
            $table->comment('Clientes da barbearia. Não usam o sistema.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
