<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Só três planos à venda (pedido do dono, 08/10): Plano Master, Plano Premium e Plano VIP, todos com
 * prazo de 30 dias. Os combos do Clube de Vantagens saem de venda (quem comprou segue com o saldo) e
 * o VIP, que era só demonstração, passa a ser vendido: 4 cabelos por R$ 100 (R$ 25 cada, como o Master).
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('planos')->where('tipo', 'combo')->update(['ativo' => false]);

        $cabelo = DB::table('servicos')->whereRaw('lower(nome) = ?', ['cabelo'])->value('id');
        $vip = DB::table('planos')->insertGetId(
            ['nome' => 'Plano VIP', 'preco' => '100.00', 'quantidade_usos' => 4, 'validade_dias' => 30, 'ativo' => true, 'tipo' => 'mensal'],
            'id',
        );

        if ($cabelo !== null) {
            DB::table('plano_servicos')->insert(['plano_id' => $vip, 'servico_id' => $cabelo, 'quantidade' => 4]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('planos')->where('nome', 'Plano VIP')->delete();
        DB::table('planos')->where('tipo', 'combo')->where('nome', 'like', 'Combo %')->update(['ativo' => true]);
    }
};
