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
        Schema::create('servicos', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(new Expression('gen_random_uuid()'));
            $table->text('nome')->unique();
            $table->enum('categoria', ['comum', 'extra', 'combo']);
            $table->decimal('preco', 10, 2);
            $table->integer('duracao_min');
            $table->boolean('ativo')->default(true);

            $table->comment('Catálogo de serviços com preço de tabela e duração.');
        });

        DB::statement('alter table servicos add constraint servicos_preco_check check (preco >= 0)');
        DB::statement('alter table servicos add constraint servicos_duracao_min_check check (duracao_min > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicos');
    }
};
