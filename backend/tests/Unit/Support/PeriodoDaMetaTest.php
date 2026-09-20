<?php

declare(strict_types=1);

use App\Support\PeriodoDaMeta;
use Carbon\CarbonImmutable;

covers(PeriodoDaMeta::class);

/*
|--------------------------------------------------------------------------
| Régua diária da meta: o que pinta o dia de verde ou de vermelho no painel
|--------------------------------------------------------------------------
|
| Setembro de 2026 tem 26 dias úteis de segunda a sábado; a semana de 14 a 20/09 tem 6.
|
*/

it('divide a meta pelos dias úteis do período inteiro, arredondando para cima', function () {
    $metaPorDia = PeriodoDaMeta::metaPorDia(
        300,
        CarbonImmutable::parse('2026-09-01'),
        CarbonImmutable::parse('2026-09-30'),
        PeriodoDaMeta::DIAS_UTEIS_PADRAO,
    );

    expect($metaPorDia)->toBe(12); // teto(300 / 26)
});

it('usa a semana inteira, não o que sobrou dela', function () {
    $metaPorDia = PeriodoDaMeta::metaPorDia(
        55,
        CarbonImmutable::parse('2026-09-14'),
        CarbonImmutable::parse('2026-09-20'),
        PeriodoDaMeta::DIAS_UTEIS_PADRAO,
    );

    expect($metaPorDia)->toBe(10); // teto(55 / 6), de segunda a sábado
});

it('conta só os dias em que o barbeiro trabalha', function () {
    // Terça, quinta e sábado: 3 dias úteis na semana.
    $metaPorDia = PeriodoDaMeta::metaPorDia(
        12,
        CarbonImmutable::parse('2026-09-14'),
        CarbonImmutable::parse('2026-09-20'),
        [2, 4, 6],
    );

    expect($metaPorDia)->toBe(4);
});

it('não divide por zero quando o período não tem dia útil nenhum', function () {
    $metaPorDia = PeriodoDaMeta::metaPorDia(
        10,
        CarbonImmutable::parse('2026-09-20'), // domingo
        CarbonImmutable::parse('2026-09-20'),
        [1],
    );

    expect($metaPorDia)->toBe(10);
});
