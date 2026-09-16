<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\User;
use App\Models\Venda;
use App\Queries\Caixa\CaixaDoDiaQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(CaixaDoDiaQuery::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 15:00:00', 'America/Sao_Paulo')));

it('abre, confere e fecha o caixa de hoje com a diferença do dinheiro', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->post(route('caixa.abrir'), ['valor_abertura' => '100,00'])->assertRedirect(route('caixa.index'));

    Atendimento::factory()->create(['data' => '2026-09-16', 'valor' => '45.00', 'caixinha' => '5.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Atendimento::factory()->create(['data' => '2026-09-16', 'valor' => '30.00', 'caixinha' => '0.00', 'forma_pagamento' => FormaPagamento::Pix]);
    Atendimento::factory()->doPlano()->create(['data' => '2026-09-16']);
    Atendimento::factory()->create(['data' => '2026-09-15', 'valor' => '99.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);
    Venda::factory()->create(['data' => '2026-09-16', 'valor_total' => '25.00', 'forma_pagamento' => FormaPagamento::Dinheiro]);

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('caixa/index')
            ->where('podeOperar', true)
            ->where('caixa.caixa.fechado', false)
            ->where('caixa.caixa.valorAberturaCentavos', 10000)
            ->where('caixa.atendimentos', 3)
            ->where('caixa.atendimentosDePlano', 1)
            ->where('caixa.totalCentavos', 10500)
            ->where('caixa.dinheiroEsperadoCentavos', 17500)
            ->where('caixa.diferencaCentavos', null));

    $caixa = Caixa::query()->firstOrFail();
    $this->actingAs($atendente)->put(route('caixa.fechar', $caixa), ['valor_contado' => '170,00'])->assertRedirect(route('caixa.index'));

    $this->actingAs($atendente)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.caixa.fechado', true)
            ->where('caixa.caixa.valorContadoCentavos', 17000)
            ->where('caixa.diferencaCentavos', -500));
});

it('mostra o caixa ainda não aberto e barra barbeiro de abrir e quem não é da equipe de ver', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page->where('caixa.caixa', null)->where('podeOperar', false));

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('caixa.abrir'), ['valor_abertura' => '10'])->assertForbidden();
    $this->actingAs(User::factory()->create())->get(route('caixa.index'))->assertForbidden();
});

it('recusa valor inválido e fechamento de caixa já fechado', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('caixa.abrir'), ['valor_abertura' => 'cem'])->assertSessionHasErrors('valor_abertura');

    $caixa = Caixa::factory()->fechado()->create();
    $this->actingAs($dono)->put(route('caixa.fechar', $caixa), ['valor_contado' => '10'])->assertForbidden();
});
