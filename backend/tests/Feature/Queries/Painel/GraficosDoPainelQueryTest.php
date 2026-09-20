<?php

declare(strict_types=1);

use App\Data\Painel\FiltroDoPainelData;
use App\Data\Painel\GraficosDoPainelData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Profissional;
use App\Queries\Painel\GraficosDoPainelQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

covers(GraficosDoPainelQuery::class);

/*
|--------------------------------------------------------------------------
| Gráficos do painel: cortes por dia, formas de pagamento e horários cheios
|--------------------------------------------------------------------------
|
| O dia de referência é sempre 19/09/2026 (uma quinta-feira).
|
*/

function graficos(?string $profissionalId = null, string $data = '2026-09-19'): GraficosDoPainelData
{
    return app(GraficosDoPainelQuery::class)->handle(new FiltroDoPainelData(
        data: CarbonImmutable::parse($data),
        profissionalId: $profissionalId,
    ));
}

function corteEm(string $data, string $hora, array $atributos = []): Atendimento
{
    return Atendimento::factory()->create([
        'data' => $data,
        'hora' => $hora,
        'valor' => '30.00',
        'forma_pagamento' => FormaPagamento::Pix,
        ...$atributos,
    ]);
}

it('devolve 14 dias, do mais antigo ao dia pedido, com o dia parado zerado', function () {
    corteEm('2026-09-19', '10:00');
    corteEm('2026-09-19', '11:00');
    corteEm('2026-09-06', '10:00');

    $porDia = graficos()->porDia;

    expect($porDia)->toHaveCount(14)
        ->and($porDia[0]->data)->toBe('2026-09-06')
        ->and($porDia[0]->atendimentos)->toBe(1)
        ->and($porDia[7]->data)->toBe('2026-09-13')
        ->and($porDia[7]->atendimentos)->toBe(0)
        ->and($porDia[7]->faturamentoCentavos)->toBe(0)
        ->and($porDia[13]->data)->toBe('2026-09-19')
        ->and($porDia[13]->atendimentos)->toBe(2)
        ->and($porDia[13]->faturamentoCentavos)->toBe(6000);
});

it('deixa de fora o que está antes da janela de 14 dias', function () {
    corteEm('2026-09-05', '10:00');

    expect(collect(graficos()->porDia)->sum('atendimentos'))->toBe(0);
});

it('soma as formas de pagamento do dia, da que mais rendeu para a que menos rendeu', function () {
    corteEm('2026-09-19', '09:00', ['forma_pagamento' => FormaPagamento::Dinheiro, 'valor' => '20.00']);
    corteEm('2026-09-19', '10:00', ['forma_pagamento' => FormaPagamento::Pix, 'valor' => '45.00']);
    corteEm('2026-09-19', '11:00', ['forma_pagamento' => FormaPagamento::Pix, 'valor' => '35.00']);
    corteEm('2026-09-18', '10:00', ['forma_pagamento' => FormaPagamento::Cartao, 'valor' => '90.00']);

    $formas = graficos()->formasDePagamento;

    expect($formas)->toHaveCount(2)
        ->and($formas[0]->forma)->toBe('pix')
        ->and($formas[0]->atendimentos)->toBe(2)
        ->and($formas[0]->valorCentavos)->toBe(8000)
        ->and($formas[1]->forma)->toBe('dinheiro')
        ->and($formas[1]->valorCentavos)->toBe(2000);
});

it('mostra o corte do combo como "combo", sem dinheiro', function () {
    Atendimento::factory()->doPlano()->create(['data' => '2026-09-19', 'hora' => '10:00']);

    $formas = graficos()->formasDePagamento;

    expect($formas)->toHaveCount(1)
        ->and($formas[0]->forma)->toBe('combo')
        ->and($formas[0]->atendimentos)->toBe(1);
});

it('junta os horários em faixas de duas horas por dia da semana', function () {
    // 16/09 é uma quarta (ISO 3); 19/09 é uma sexta (ISO 5).
    corteEm('2026-09-16', '09:10');
    corteEm('2026-09-16', '09:50');
    corteEm('2026-09-16', '10:30');
    corteEm('2026-09-16', '14:00');
    corteEm('2026-09-19', '19:30');

    $horarios = collect(graficos()->horarios);
    $quartaDeManha = $horarios->firstWhere(fn ($faixa) => $faixa->diaSemana === 3 && $faixa->hora === 8);
    $quartaDeTarde = $horarios->firstWhere(fn ($faixa) => $faixa->diaSemana === 3 && $faixa->hora === 14);
    $sextaDeNoite = $horarios->firstWhere(fn ($faixa) => $faixa->diaSemana === 5 && $faixa->hora === 18);

    expect($quartaDeManha?->atendimentos)->toBe(3)
        ->and($quartaDeTarde?->atendimentos)->toBe(1)
        ->and($sextaDeNoite?->atendimentos)->toBe(1);
});

it('ignora no mapa de horários o atendimento lançado sem hora', function () {
    corteEm('2026-09-17', '10:00');
    Atendimento::factory()->create(['data' => '2026-09-17', 'hora' => null, 'forma_pagamento' => FormaPagamento::Pix]);

    expect(collect(graficos()->horarios)->sum('atendimentos'))->toBe(1);
});

it('entrega ao barbeiro só os cortes dele', function () {
    $neto = Profissional::factory()->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);
    corteEm('2026-09-19', '10:00', ['profissional_id' => $neto->id]);
    corteEm('2026-09-19', '11:00');

    $doNeto = graficos($neto->id);

    expect($doNeto->porDia[13]->atendimentos)->toBe(1)
        ->and(collect($doNeto->formasDePagamento)->sum('atendimentos'))->toBe(1);
});

it('monta os três gráficos em três consultas, para qualquer volume', function () {
    Atendimento::factory()->count(30)->create(['data' => '2026-09-19', 'hora' => '10:00', 'forma_pagamento' => FormaPagamento::Pix]);

    DB::flushQueryLog();
    DB::enableQueryLog();
    graficos();
    $consultas = DB::getQueryLog();
    DB::disableQueryLog();

    expect($consultas)->toHaveCount(3);
});

it('não grava nada', function () {
    corteEm('2026-09-19', '10:00');
    $antes = Atendimento::query()->count();

    graficos();

    expect(Atendimento::query()->count())->toBe($antes);
});
