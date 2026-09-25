<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Barbeiros\RankingController;
use App\Models\Atendimento;
use App\Models\Profissional;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(RankingController::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 10:00', 'America/Sao_Paulo'));
    $this->luan = Profissional::factory()->create(['nome' => 'Luan']);
    Atendimento::factory()->for($this->luan)->create(['data' => '2026-09-18', 'valor' => '35.00']);
    Atendimento::factory()->for($this->luan)->create(['data' => '2026-08-05', 'valor' => '50.00']);
});

it('abre o ranking no mês de hoje com o faturado de todos para o dono', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.ranking'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('barbeiros/ranking')
            ->where('ranking.mes', '2026-09')
            ->where('ranking.atendimentos.0.nome', 'Luan')
            ->where('ranking.atendimentos.0.valor', 1)
            ->where('ranking.faturamento.0.posicao', 1)
            ->where('ranking.faturamento.0.valor', 3500));
});

it('mostra a posição para toda a equipe, mas o R$ só do próprio barbeiro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('barbeiros.ranking'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('ranking.faturamento.0.nome', 'Luan')
            ->where('ranking.faturamento.0.valor', null)
            ->where('ranking.atendimentos.0.valor', 1));

    $this->luan->update(['user_id' => User::factory()->create()->id]);
    $this->actingAs($this->luan->user)->get(route('barbeiros.ranking'))
        ->assertInertia(fn (Assert $page) => $page->where('ranking.faturamento.0.valor', 3500));
});

it('mostra o mês pedido e recusa mês inválido ou quem não é da equipe', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.ranking', ['mes' => '2026-08']))
        ->assertInertia(fn (Assert $page) => $page->where('ranking.mes', '2026-08')->where('ranking.faturamento.0.valor', 5000));

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.ranking', ['mes' => '2026-13']))
        ->assertSessionHasErrors('mes');
    $this->actingAs(User::factory()->create())->get(route('barbeiros.ranking'))
        ->assertForbidden();
});
