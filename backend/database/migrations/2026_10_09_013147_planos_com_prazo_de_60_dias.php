<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Prazo dos planos (pedido do dono, 08/10): 60 dias para as vendas novas. Quem já tem plano segue
 * com o prazo de antes; dá para mudar na aba Planos (Editar prazo).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('planos')->where('tipo', 'mensal')->update(['validade_dias' => 60]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('planos')->where('tipo', 'mensal')->update(['validade_dias' => 30]);
    }
};
