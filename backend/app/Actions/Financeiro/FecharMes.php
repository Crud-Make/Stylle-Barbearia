<?php

declare(strict_types=1);

namespace App\Actions\Financeiro;

use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Financeiro\FecharMesData;
use App\Data\Financeiro\FinanceiroDoMesData;
use App\Enums\FormaPagamento;
use App\Exceptions\MesEmAndamento;
use App\Models\FechamentoMensal;
use App\Models\User;
use App\Support\Dinheiro;
use App\Support\Hoje;
use Carbon\CarbonImmutable;

/**
 * Fecha o mês do Financeiro: grava os totais do mês (as contas do FinanceiroDoMesQuery), quem
 * fechou, quando e a observação. Só mês que já terminou, porque depois dele ninguém lança mais
 * nada ali. Idempotente: o unique(mes) faz o segundo fechamento devolver o primeiro, sem mudar nada.
 */
final class FecharMes
{
    public function handle(FecharMesData $dados, FinanceiroDoMesData $totais, User $user): FechamentoMensal
    {
        $mes = CarbonImmutable::createFromFormat('!Y-m', $dados->mes, Hoje::FUSO) ?: throw new MesEmAndamento('Mês inválido.');

        if (! $mes->endOfMonth()->startOfDay()->lessThan(Hoje::data())) {
            throw new MesEmAndamento('O mês só fecha depois do último dia: no dia 1 do mês seguinte.');
        }

        return FechamentoMensal::query()->createOrFirst(['mes' => $mes->toDateString()], [
            'atendimentos' => $totais->atendimentos,
            'servicos' => Dinheiro::decimal($totais->servicosCentavos),
            'caixinha' => Dinheiro::decimal($totais->caixinhaCentavos),
            'vendas' => Dinheiro::decimal($totais->vendasCentavos),
            'entradas_pix' => Dinheiro::decimal(self::entrada($totais, FormaPagamento::Pix)),
            'entradas_dinheiro' => Dinheiro::decimal(self::entrada($totais, FormaPagamento::Dinheiro)),
            'entradas_cartao' => Dinheiro::decimal(self::entrada($totais, FormaPagamento::Cartao)),
            'comissoes' => Dinheiro::decimal($totais->comissoesCentavos),
            'saidas' => Dinheiro::decimal($totais->saidasCentavos),
            'lucro' => Dinheiro::decimal($totais->lucroCentavos),
            'observacao' => $dados->observacao,
            'fechado_por' => $user->id,
            'fechado_em' => now(),
        ]);
    }

    private static function entrada(FinanceiroDoMesData $totais, FormaPagamento $forma): int
    {
        $entradas = array_filter($totais->entradasPorForma, fn (EntradaPorFormaData $entrada): bool => $entrada->forma === $forma->value);

        return array_sum(array_map(fn (EntradaPorFormaData $entrada): int => $entrada->totalCentavos, $entradas));
    }
}
