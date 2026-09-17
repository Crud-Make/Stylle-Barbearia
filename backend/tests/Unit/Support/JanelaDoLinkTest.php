<?php

declare(strict_types=1);

use App\Support\JanelaDoLink;
use Carbon\CarbonImmutable;

covers(JanelaDoLink::class);

beforeEach(fn () => CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo')));
afterEach(fn () => CarbonImmutable::setTestNow());

it('abre 14 dias a partir de hoje no fuso da barbearia', function () {
    $dias = array_map(fn (CarbonImmutable $dia): string => $dia->toDateString(), JanelaDoLink::dias());

    expect($dias)->toHaveCount(14)
        ->and($dias[0])->toBe('2026-09-16')
        ->and($dias[13])->toBe('2026-09-29')
        ->and(JanelaDoLink::abreNoDia(CarbonImmutable::parse('2026-09-29', 'America/Sao_Paulo')))->toBeTrue()
        ->and(JanelaDoLink::abreNoDia(CarbonImmutable::parse('2026-09-30', 'America/Sao_Paulo')))->toBeFalse()
        ->and(JanelaDoLink::abreNoDia(CarbonImmutable::parse('2026-09-15', 'America/Sao_Paulo')))->toBeFalse();
});

it('aceita a partir de 1 hora antes', function (string $inicio, bool $aceita) {
    expect(JanelaDoLink::aceita(CarbonImmutable::parse($inicio, 'America/Sao_Paulo')))->toBe($aceita);
})->with([
    'em menos de 1 hora' => ['2026-09-16 10:59', false],
    'com 1 hora exata' => ['2026-09-16 11:00', true],
    'no último dia' => ['2026-09-29 18:00', true],
    'depois do último dia' => ['2026-09-30 09:00', false],
]);
