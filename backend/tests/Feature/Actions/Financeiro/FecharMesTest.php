<?php

declare(strict_types=1);

use App\Actions\Financeiro\FecharMes;
use App\Data\Caixa\EntradaPorFormaData;
use App\Data\Financeiro\FecharMesData;
use App\Data\Financeiro\FinanceiroDoMesData;
use App\Exceptions\MesEmAndamento;
use App\Models\FechamentoMensal;
use App\Models\User;
use Carbon\CarbonImmutable;

covers(FecharMes::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-10-01 09:00:00', 'America/Sao_Paulo')));

function totaisDoMes(int $lucroCentavos = -1050): FinanceiroDoMesData
{
    return new FinanceiroDoMesData(
        mes: '2026-09', atendimentos: 3, servicosCentavos: 9000, caixinhaCentavos: 500, vendasCentavos: 2500, entradasCentavos: 12000,
        comissoesCentavos: 4550, saidasCentavos: 8000, lucroCentavos: $lucroCentavos,
        entradasPorForma: [
            new EntradaPorFormaData('pix', 3000, 0, 2500, 5500),
            new EntradaPorFormaData('dinheiro', 3000, 500, 0, 3500),
            new EntradaPorFormaData('cartao', 3000, 0, 0, 3000),
        ],
        dias: [], diasComCaixaAberto: [], fechamento: null, podeFechar: true,
    );
}

it('grava os totais do mês com quem fechou, mesmo com prejuízo', function () {
    $dono = User::factory()->create();

    $fechamento = app(FecharMes::class)->handle(new FecharMesData('2026-09', 'Mês fraco'), totaisDoMes(), $dono);

    expect($fechamento->refresh())
        ->mes->toDateString()->toBe('2026-09-01')
        ->atendimentos->toBe(3)
        ->servicos->toBe('90.00')
        ->caixinha->toBe('5.00')
        ->vendas->toBe('25.00')
        ->entradas_pix->toBe('55.00')
        ->entradas_dinheiro->toBe('35.00')
        ->entradas_cartao->toBe('30.00')
        ->comissoes->toBe('45.50')
        ->saidas->toBe('80.00')
        ->lucro->toBe('-10.50')
        ->observacao->toBe('Mês fraco')
        ->fechado_por->toBe($dono->id);
});

it('devolve o fechamento já gravado sem mudar nada', function () {
    $primeiro = app(FecharMes::class)->handle(new FecharMesData('2026-09', null), totaisDoMes(), User::factory()->create());

    $segundo = app(FecharMes::class)->handle(new FecharMesData('2026-09', 'outra'), totaisDoMes(99900), User::factory()->create());

    expect($segundo->id)->toBe($primeiro->id)
        ->and(FechamentoMensal::query()->sole())->lucro->toBe('-10.50')->observacao->toBeNull();
});

it('recusa o mês que ainda não terminou', function () {
    app(FecharMes::class)->handle(new FecharMesData('2026-10', null), totaisDoMes(), User::factory()->create());
})->throws(MesEmAndamento::class, 'O mês só fecha depois do último dia: no dia 1 do mês seguinte.');
