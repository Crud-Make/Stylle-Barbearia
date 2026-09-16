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
        Schema::create('planos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->text('nome')->unique();
            $table->decimal('preco', 10, 2);
            $table->integer('quantidade_usos');
            $table->integer('validade_dias');
            $table->boolean('ativo')->default(true);

            $table->comment('Planos de assinatura: quantidade de usos dentro da validade.');
        });

        DB::statement('alter table planos add constraint planos_preco_check check (preco >= 0)');
        DB::statement('alter table planos add constraint planos_quantidade_usos_check check (quantidade_usos > 0)');
        DB::statement('alter table planos add constraint planos_validade_dias_check check (validade_dias > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planos');
    }
};
