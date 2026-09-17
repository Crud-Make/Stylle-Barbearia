<?php

declare(strict_types=1);

use App\Data\ClienteData;
use App\Data\FidelidadeData;
use App\Enums\Papel;
use App\Http\Controllers\Cadastros\ClienteController;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Support\Fidelidade;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

covers(ClienteController::class, Cliente::class, ClienteData::class, FidelidadeData::class, Fidelidade::class);

it('counts only the services of the current month towards the loyalty haircut', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 12:00', 'America/Sao_Paulo'));
    $cliente = Cliente::factory()->create();
    Atendimento::factory()->for($cliente)->create(['data' => '2026-08-31']);
    Atendimento::factory()->for($cliente)->create(['data' => '2026-09-01']);
    Atendimento::factory()->for($cliente)->create(['data' => '2026-09-16']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.atendimentos', 3)
            ->where('clientes.data.0.fidelidade', [
                'atendimentosNoMes' => 2,
                'atendimentosPorCorte' => 3,
                'ganhouCorte' => false,
            ]));
});

it('earns the free haircut with three or more services in the month', function (int $atendimentos) {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 12:00', 'America/Sao_Paulo'));
    $cliente = Cliente::factory()->create();
    Atendimento::factory()->count($atendimentos)->for($cliente)->create(['data' => '2026-09-10']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.fidelidade.atendimentosNoMes', $atendimentos)
            ->where('clientes.data.0.fidelidade.ganhouCorte', true));
})->with([3, 4]);

it('turns the month at midnight in São Paulo, not in UTC', function () {
    $cliente = Cliente::factory()->create();
    Atendimento::factory()->count(3)->for($cliente)->create(['data' => '2026-09-30']);
    $atendente = usuarioDaEquipe(Papel::Atendente);

    // 23:30 em São Paulo já é 1º de outubro em UTC: ainda vale setembro.
    $this->travelTo(CarbonImmutable::parse('2026-09-30 23:30', 'America/Sao_Paulo'));
    $this->actingAs($atendente)
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.fidelidade.atendimentosNoMes', 3)
            ->where('clientes.data.0.fidelidade.ganhouCorte', true));

    $this->travelTo(CarbonImmutable::parse('2026-10-01 00:30', 'America/Sao_Paulo'));
    $this->actingAs($atendente)
        ->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('clientes.data.0.fidelidade.atendimentosNoMes', 0)
            ->where('clientes.data.0.fidelidade.ganhouCorte', false));
});

it('counts the loyalty of the whole page without one query per client', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 12:00', 'America/Sao_Paulo'));
    $atendente = usuarioDaEquipe(Papel::Atendente);
    $clienteComVisita = fn () => Atendimento::factory()->for(Cliente::factory())->create(['data' => '2026-09-10']);

    collect(range(1, 2))->each($clienteComVisita);
    $this->actingAs($atendente)->get(route('clientes.index'))->assertOk();
    DB::enableQueryLog();
    $this->actingAs($atendente)->get(route('clientes.index'))->assertOk();
    $consultasComDois = count(DB::getQueryLog());

    collect(range(1, 6))->each($clienteComVisita);
    DB::flushQueryLog();
    $this->actingAs($atendente)->get(route('clientes.index'))->assertOk();

    expect(count(DB::getQueryLog()))->toBe($consultasComDois);
});
