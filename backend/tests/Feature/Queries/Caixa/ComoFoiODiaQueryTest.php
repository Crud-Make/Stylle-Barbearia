<?php

declare(strict_types=1);

use App\Data\Caixa\ComoFoiODiaData;
use App\Enums\Periodo;
use App\Enums\RecordeDoDia;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Meta;
use App\Models\Profissional;
use App\Queries\Caixa\ComoFoiODiaQuery;
use Carbon\CarbonImmutable;

covers(ComoFoiODiaQuery::class);

/**
 * @param  array<string, int>  $porDia  data => quantos atendimentos de R$ 40
 */
function atendimentosPorDia(array $porDia): void
{
    $barbeiro = Profissional::factory()->create();

    foreach ($porDia as $data => $quantos) {
        Atendimento::factory()->count($quantos)->create(['profissional_id' => $barbeiro->id, 'data' => $data, 'valor' => '40.00']);
    }
}

function comoFoiODia(string $data): ?ComoFoiODiaData
{
    return app(ComoFoiODiaQuery::class)->handle(CarbonImmutable::parse($data));
}

it('só aparece com o caixa do dia fechado', function () {
    atendimentosPorDia(['2026-09-26' => 3]);

    expect(comoFoiODia('2026-09-26'))->toBeNull();

    $caixa = Caixa::factory()->create(['data' => '2026-09-26']);
    expect(comoFoiODia('2026-09-26'))->toBeNull();

    $caixa->update(['fechado_por' => $caixa->aberto_por, 'fechado_em' => now(), 'valor_contado' => '100.00']);
    expect(comoFoiODia('2026-09-26'))->not->toBeNull();
});

it('monta o placar do exemplo do negocio.md: melhor sábado do mês e 3 dias no ritmo da meta', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    atendimentosPorDia([
        '2026-09-18' => 17, '2026-09-19' => 15, '2026-09-21' => 5, '2026-09-22' => 11,
        '2026-09-23' => 8, '2026-09-24' => 12, '2026-09-25' => 17, '2026-09-26' => 16,
    ]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    $dia = comoFoiODia('2026-09-26');

    expect($dia?->data)->toBe('2026-09-26')
        ->and($dia?->atendimentos)->toBe(16)
        ->and($dia?->faturamentoCentavos)->toBe(64000)
        ->and($dia?->diferencaParaSemanaPassada)->toBe(1)
        ->and($dia?->recorde)->toBe(RecordeDoDia::DiaDaSemana)
        ->and($dia?->meta)->toBe(300)
        ->and($dia?->realizadosNaMeta)->toBe(101)
        ->and($dia?->sequencia)->toBe(3);
});

it('é o melhor dia do mês quando passa todos os dias anteriores do mês', function () {
    atendimentosPorDia(['2026-09-24' => 12, '2026-09-25' => 17, '2026-09-26' => 18]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    expect(comoFoiODia('2026-09-26')?->recorde)->toBe(RecordeDoDia::Mes);
});

it('não conta empate, dia de outro mês nem o primeiro dia trabalhado do mês como recorde', function () {
    atendimentosPorDia(['2026-08-29' => 30, '2026-09-01' => 10, '2026-09-19' => 12, '2026-09-26' => 12]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-01']);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    expect(comoFoiODia('2026-09-26')?->recorde)->toBeNull()
        ->and(comoFoiODia('2026-09-01')?->recorde)->toBeNull();
});

it('não compara com a semana passada quando não houve atendimento nela', function () {
    atendimentosPorDia(['2026-09-26' => 4]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    expect(comoFoiODia('2026-09-26')?->diferencaParaSemanaPassada)->toBeNull();
});

it('sem meta da barbearia não há meta nem sequência', function () {
    Meta::factory()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 1]);
    atendimentosPorDia(['2026-09-25' => 20, '2026-09-26' => 20]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    $dia = comoFoiODia('2026-09-26');

    expect($dia?->meta)->toBeNull()
        ->and($dia?->realizadosNaMeta)->toBe(0)
        ->and($dia?->sequencia)->toBe(0);
});

it('pula o domingo sem atendimento na sequência e para no dia abaixo do ritmo', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    atendimentosPorDia(['2026-09-24' => 11, '2026-09-25' => 12, '2026-09-26' => 13, '2026-09-28' => 12]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-28']);

    expect(comoFoiODia('2026-09-28')?->sequencia)->toBe(3);
});

it('não tem sequência quando o próprio dia ficou abaixo do ritmo', function () {
    Meta::factory()->daBarbearia()->create(['periodo' => Periodo::Mensal, 'atendimentos' => 300]);
    atendimentosPorDia(['2026-09-25' => 20, '2026-09-26' => 3]);
    Caixa::factory()->fechado()->create(['data' => '2026-09-26']);

    expect(comoFoiODia('2026-09-26')?->sequencia)->toBe(0);
});
