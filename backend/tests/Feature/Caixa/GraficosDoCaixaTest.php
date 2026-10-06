<?php

declare(strict_types=1);

use App\Data\Caixa\BarbeiroNoCaixaData;
use App\Data\Caixa\GraficosDoCaixaData;
use App\Data\Caixa\HoraDoCaixaData;
use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Queries\Caixa\GraficosDoCaixaQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(GraficosDoCaixaQuery::class, GraficosDoCaixaData::class, BarbeiroNoCaixaData::class, HoraDoCaixaData::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-18 15:00:00', 'America/Sao_Paulo')));

it('mostra no caixa quanto cada barbeiro fez, o movimento por hora e os infantis', function () {
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $neto = Profissional::factory()->create(['nome' => 'Neto', 'papel' => Papel::Barbeiro]);
    $atendente = usuarioDaEquipe(Papel::Atendente);
    Caixa::factory()->create(['data' => '2026-09-18', 'aberto_por' => $atendente->id]);
    $corte = fn (Profissional $quem, string $hora, string $valor, ?FormaPagamento $forma = FormaPagamento::Pix) => Atendimento::factory()->for($quem, 'profissional')
        ->create(['data' => '2026-09-18', 'hora' => $hora, 'valor' => $valor, 'forma_pagamento' => $forma]);

    $corte($neto, '09:10', '30.00');
    $corte($eduardo, '09:50', '45.00');
    $corte($eduardo, '14:05', '30.00');
    Atendimento::factory()->for($neto, 'profissional')->infantil()->create(['data' => '2026-09-18', 'hora' => '20:30', 'valor' => '25.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Atendimento::factory()->for($eduardo, 'profissional')->doPlano()->create(['data' => '2026-09-18', 'hora' => '14:40']);
    $corte($neto, '10:00', '99.00')->update(['data' => '2026-09-17']);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('graficos.porBarbeiro', [
                ['nome' => 'Eduardo', 'atendimentos' => 3, 'valorCentavos' => 10000],
                ['nome' => 'Neto', 'atendimentos' => 2, 'valorCentavos' => 5500],
            ])
            ->has('graficos.porHora', 13)
            ->where('graficos.porHora.0', ['hora' => 8, 'atendimentos' => 0])
            ->where('graficos.porHora.1', ['hora' => 9, 'atendimentos' => 2])
            ->where('graficos.porHora.6', ['hora' => 14, 'atendimentos' => 2])
            ->where('graficos.porHora.12', ['hora' => 20, 'atendimentos' => 1])
            ->where('graficos.infantis', 1));
});

it('deixa o movimento por hora vazio no caixa de dia passado, lançado sem hora', function () {
    Atendimento::factory()->create(['data' => '2026-09-10', 'hora' => null]);

    $graficos = app(GraficosDoCaixaQuery::class)->handle(CarbonImmutable::parse('2026-09-10', 'America/Sao_Paulo'));

    expect($graficos->porHora)->toBe([])
        ->and($graficos->porBarbeiro)->toHaveCount(1)
        ->and($graficos->infantis)->toBe(0);
});
