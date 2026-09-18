<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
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
        Schema::table('vendas', function (Blueprint $table) {
            $table->uuid('carrinho_id')->nullable();
            $table->unique(['carrinho_id', 'produto_id'], 'vendas_carrinho_produto_unique');
        });

        DB::statement("comment on column vendas.carrinho_id is 'Carrinho da loja que gerou a venda (chave gerada na tela): agrupa os itens vendidos juntos e impede lançar o mesmo carrinho duas vezes.'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropUnique('vendas_carrinho_produto_unique');
            $table->dropColumn('carrinho_id');
        });
    }
};
