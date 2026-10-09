<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Barbeiros\AcertoController;
use App\Models\Atendimento;
use App\Models\Profissional;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(AcertoController::class);

/**
 * Aba Financeiro dos Barbeiros: o acerto do mês, o mesmo do Financeiro. O dono vê todos, o barbeiro
 * só o próprio e a atendente nenhum (ProfissionalPolicy::verFaturamento).
 */
beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $this->outro = Profissional::factory()->create(['nome' => 'Outro']);
    Atendimento::factory()->for($this->barbeiro->profissional)->create(['data' => '2026-09-18', 'valor' => '35.00']);
    Atendimento::factory()->for($this->outro)->create(['data' => '2026-09-18', 'valor' => '50.00']);
});

it('mostra ao dono o acerto de todos os barbeiros do mês', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.financeiro'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('barbeiros/financeiro')
            ->where('mes', '2026-09')
            ->has('acertos', 2));
});

it('mostra ao barbeiro só o próprio acerto e à atendente nenhum', function () {
    $this->actingAs($this->barbeiro)->get(route('barbeiros.financeiro'))
        ->assertInertia(fn (Assert $page) => $page->has('acertos', 1)
            ->where('acertos.0.id', $this->barbeiro->profissional?->id));

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('barbeiros.financeiro'))
        ->assertInertia(fn (Assert $page) => $page->has('acertos', 0));
});

it('abre no app do barbeiro', function () {
    config(['app.area' => 'barbeiro']);

    $this->actingAs($this->barbeiro)->get(route('barbeiros.financeiro'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('barbeiros/financeiro'));
});
