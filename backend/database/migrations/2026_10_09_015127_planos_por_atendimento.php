<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Os planos contam por atendimento (pedido do dono, 08/10): cada vinda gasta 1, com só cabelo, só
 * barba ou os dois, e vale o preço ÷ atendimentos. Plano Master R$ 200 em 4 (R$ 50), Plano Premium
 * R$ 110 em 2 (R$ 55) e Plano VIP R$ 100 em 1 (R$ 100), todos com cabelo e barba. O saldo por
 * serviço (plano_servicos.quantidade) deixa de valer. O preço, os atendimentos e o prazo se mudam na
 * aba Planos.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $servicos = DB::table('servicos')->whereRaw('lower(nome) in (?, ?)', ['cabelo', 'barba'])->pluck('id')->all();

        foreach (['Plano Master' => 4, 'Plano Premium' => 2, 'Plano VIP' => 1] as $nome => $atendimentos) {
            $plano = DB::table('planos')->where('nome', $nome)->value('id');

            if ($plano === null) {
                continue;
            }

            DB::table('planos')->where('id', $plano)->update(['quantidade_usos' => $atendimentos]);
            DB::table('plano_servicos')->where('plano_id', $plano)->delete();

            foreach ($servicos as $servico) {
                DB::table('plano_servicos')->insert(['plano_id' => $plano, 'servico_id' => $servico, 'quantidade' => null]);
            }
        }
    }

    /**
     * Reverse the migrations: volta ao saldo por serviço (Master 4+4, Premium 2+2, VIP 4 cabelos).
     */
    public function down(): void
    {
        $cabelo = DB::table('servicos')->whereRaw('lower(nome) = ?', ['cabelo'])->value('id');
        $barba = DB::table('servicos')->whereRaw('lower(nome) = ?', ['barba'])->value('id');

        foreach (['Plano Master' => [4, 4], 'Plano Premium' => [2, 2], 'Plano VIP' => [4, 0]] as $nome => [$cabelos, $barbas]) {
            $plano = DB::table('planos')->where('nome', $nome)->value('id');

            if ($plano === null) {
                continue;
            }

            DB::table('planos')->where('id', $plano)->update(['quantidade_usos' => $cabelos + $barbas]);
            DB::table('plano_servicos')->where('plano_id', $plano)->delete();
            $this->restaurarSaldo($plano, [[$cabelo, $cabelos], [$barba, $barbas]]);
        }
    }

    /**
     * @param  list<array{mixed, int}>  $saldos
     */
    private function restaurarSaldo(mixed $plano, array $saldos): void
    {
        foreach ($saldos as [$servico, $quantidade]) {
            if ($servico !== null && $quantidade > 0) {
                DB::table('plano_servicos')->insert(['plano_id' => $plano, 'servico_id' => $servico, 'quantidade' => $quantidade]);
            }
        }
    }
};
