| Gráficos do painel: cortes por dia, pagamentos, horários cheios e a semana de cada barbeiro
|--------------------------------------------------------------------------
|
| O dia de referência é sempre 19/09/2026, um sábado (ISO 6).<?php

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
| Gráficos do painel: cortes por dia, pagamentos, horários e a semana de cada barbeiro
|--------------------------------------------------------------------------
|
| O dia de referência é sempre 19/09/2026, um sábado (ISO 6).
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
    // 16/09/2026 é quarta (ISO 3) e 19/09 é sábado (ISO 6).
    // A faixa das 8h vai até 9h59: o corte das 10:30 já cai na faixa das 10h.
    corteEm('2026-09-16', '09:10');
    corteEm('2026-09-16', '09:50');
    corteEm('2026-09-16', '10:30');
    corteEm('2026-09-16', '14:00');
    corteEm('2026-09-19', '19:30');

    $horarios = collect(graficos()->horarios);
    $faixa = fn (int $dia, int $hora) => $horarios->firstWhere(fn ($linha) => $linha->diaSemana === $dia && $linha->hora === $hora);

    expect($faixa(3, 8)?->atendimentos)->toBe(2)
        ->and($faixa(3, 10)?->atendimentos)->toBe(1)
        ->and($faixa(3, 14)?->atendimentos)->toBe(1)
        ->and($faixa(6, 18)?->atendimentos)->toBe(1)
        ->and($faixa(3, 12))->toBeNull();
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

it('dá a série de 7 dias de cada barbeiro, só com os dias em que atendeu', function () {
    $luan = Profissional::factory()->dono()->create(['nome' => 'Luan']);
    $neto = Profissional::factory()->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);

    corteEm('2026-09-18', '10:00', ['profissional_id' => $luan->id]);
    corteEm('2026-09-19', '10:00', ['profissional_id' => $luan->id]);
    corteEm('2026-09-19', '11:00', ['profissional_id' => $luan->id]);
    corteEm('2026-09-19', '15:00', ['profissional_id' => $neto->id]);
    // 12/09 fica fora da janela de 7 dias, que começa em 13/09.
    corteEm('2026-09-12', '10:00', ['profissional_id' => $luan->id]);

    $serie = collect(graficos()->porBarbeiroPorDia);
    $doLuan = $serie->where('profissionalId', $luan->id);

    expect($doLuan)->toHaveCount(2)
        ->and($doLuan->firstWhere('data', '2026-09-19')?->atendimentos)->toBe(2)
        ->and($doLuan->firstWhere('data', '2026-09-18')?->atendimentos)->toBe(1)
        ->and($doLuan->firstWhere('data', '2026-09-12'))->toBeNull()
        ->and($serie->where('profissionalId', $neto->id))->toHaveCount(1);
});

it('monta os gráficos em quatro consultas, para qualquer volume', function () {
    Atendimento::factory()->count(30)->create(['data' => '2026-09-19', 'hora' => '10:00', 'forma_pagamento' => FormaPagamento::Pix]);

    DB::flushQueryLog();
    DB::enableQueryLog();
    graficos();
    $consultas = DB::getQueryLog();
    DB::disableQueryLog();

    expect($consultas)->toHaveCount(4);
});

it('não grava nada', function () {
    corteEm('2026-09-19', '10:00');
    $antes = Atendimento::query()->count();

    graficos();

    expect(Atendimento::query()->count())->toBe($antes);
});
