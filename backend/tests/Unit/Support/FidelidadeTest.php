<?php

declare(strict_types=1);

use App\Support\Fidelidade;
use Carbon\CarbonImmutable;

covers(Fidelidade::class);

afterEach(fn () => CarbonImmutable::setTestNow());

it('earns a free haircut from the third service in the month on', function (int $atendimentosNoMes, bool $ganhou) {
    expect(Fidelidade::ganhouCorte($atendimentosNoMes))->toBe($ganhou);
})->with([
    'none' => [0, false],
    'two' => [2, false],
    'three' => [3, true],
    'more than three' => [5, true],
]);

it('takes the current month in São Paulo, even when it is already next month in UTC', function () {
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-09-30 23:30', 'America/Sao_Paulo'));

    expect(Fidelidade::mesCorrente())->toBe(['2026-09-01', '2026-09-30']);

    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-10-01 00:30', 'America/Sao_Paulo'));

    expect(Fidelidade::mesCorrente())->toBe(['2026-10-01', '2026-10-31']);
});
