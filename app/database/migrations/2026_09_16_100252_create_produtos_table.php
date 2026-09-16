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
        Schema::create('produtos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->text('nome')->unique();
            $table->enum('tipo', ['revenda', 'expositor']);
            $table->decimal('preco', 10, 2);
            $table->decimal('comissao_percentual', 5, 2)->nullable()->comment('Sugestão de comissão na venda.');
            $table->boolean('ativo')->default(true);

            $table->comment('Produtos de revenda (com vendedor) e do expositor (sem vendedor).');
        });

        DB::statement('alter table produtos add constraint produtos_preco_check check (preco >= 0)');
        DB::statement('alter table produtos add constraint produtos_comissao_percentual_check check (comissao_percentual between 0 and 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
