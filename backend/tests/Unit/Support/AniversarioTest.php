<?php

declare(strict_types=1);

use App\Support\Aniversario;
use Carbon\CarbonImmutable;

covers(Aniversario::class);

it('lê o aniversário digitado com ou sem ano', function (string $digitado, string $aniversario, ?int $ano) {
    expect(Aniversario::ler($digitado))->toBe(['aniversario' => $aniversario, 'ano' => $ano]);
})->with([
    'dia e mês' => ['22/09', '09-22', null],
    'sem zero' => ['5/3', '03-05', null],
    'com ano' => ['22/09/1995', '09-22', 1995],
    'com traço e espaços' => [' 01-12 ', '12-01', null],
    '29/02 sem ano' => ['29/02', '02-29', null],
]);

it('recusa data que não existe ou ano fora da faixa', function (string $digitado) {
    expect(Aniversario::ler($digitado))->toBeNull();
})->with(['31/04', '32/01', '10/13', '29/02/2023', '22/09/1899', '22/09/2999', 'setembro', '22/09/95']);

it('mostra o aniversário como a tela usa', function () {
    expect(Aniversario::paraTela('09-22', null))->toBe('22/09')
        ->and(Aniversario::paraTela('09-22', 1995))->toBe('22/09/1995')
        ->and(Aniversario::paraTela(null, 1995))->toBeNull();
});

it('diz se o aniversário cai na semana do dia, de segunda a domingo', function (?string $aniversario, string $dia, bool $esperado) {
    expect(Aniversario::naSemana($aniversario, CarbonImmutable::parse($dia)))->toBe($esperado);
})->with([
    'mesmo dia' => ['09-22', '2026-09-22', true],
    'domingo da mesma semana' => ['09-27', '2026-09-21', true],
    'semana seguinte' => ['09-28', '2026-09-27', false],
    'sem aniversário' => [null, '2026-09-22', false],
    '29/02 em ano sem 29/02 vale no dia 28' => ['02-29', '2027-02-24', true],
    '29/02 em ano bissexto' => ['02-29', '2028-02-29', true],
]);
