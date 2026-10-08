<?php

declare(strict_types=1);

use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\EstiloDeCorte;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Cadastros\CortesFeitosQuery;
use App\Queries\Cadastros\NumerosDaAgendaQuery;
use App\Queries\Cadastros\ProximosHorariosQuery;
use Carbon\CarbonImmutable;

covers(NumerosDaAgendaQuery::class, ProximosHorariosQuery::class, CortesFeitosQuery::class);

/** Horário do barbeiro no dia e hora de Brasília. */
function horarioDe(Profissional $quem, string $quando, StatusAgendamento $status = StatusAgendamento::Agendado): Agendamento
{
    $inicio = CarbonImmutable::parse($quando, 'America/Sao_Paulo');

    return Agendamento::factory()->for($quem)->create(['inicio' => $inicio->utc(), 'fim' => $inicio->addHour()->utc(), 'status' => $status]);
}

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 10:00', 'America/Sao_Paulo'));
    $this->eduardo = Profissional::factory()->create();
});

it('conta os horários do mês por situação, no fuso da barbearia', function () {
    horarioDe($this->eduardo, '2026-09-01 00:30', StatusAgendamento::Atendido);
    horarioDe($this->eduardo, '2026-09-10 10:00', StatusAgendamento::Faltou);
    horarioDe($this->eduardo, '2026-09-11 10:00', StatusAgendamento::Cancelado);
    horarioDe($this->eduardo, '2026-09-30 22:30');
    horarioDe($this->eduardo, '2026-08-31 23:30', StatusAgendamento::Atendido);
    horarioDe(Profissional::factory()->create(), '2026-09-12 10:00');

    $numeros = app(NumerosDaAgendaQuery::class)->handle(CarbonImmutable::parse('2026-09-01'), $this->eduardo->id);

    expect($numeros)->toHaveCount(1)
        ->and($numeros[$this->eduardo->id]->toArray())->toBe(['marcados' => 4, 'atendidos' => 1, 'faltas' => 1, 'desmarcados' => 1]);
});

it('lista os próximos horários ainda marcados, do mais cedo ao mais tarde', function () {
    $servico = Servico::factory()->create(['nome' => 'Cabelo']);
    horarioDe($this->eduardo, '2026-09-22 14:00')->servicos()->attach($servico);
    horarioDe($this->eduardo, '2026-09-20 09:00')->update(['cliente_id' => Cliente::factory()->create(['nome' => 'Rafa'])->id]);
    horarioDe($this->eduardo, '2026-09-19 09:00');
    horarioDe($this->eduardo, '2026-09-21 09:00', StatusAgendamento::Cancelado);

    $proximos = app(ProximosHorariosQuery::class)->handle($this->eduardo);

    expect(collect($proximos)->map(fn ($h) => [$h->data, $h->inicio])->all())->toBe([['2026-09-20', '09:00'], ['2026-09-22', '14:00']])
        ->and($proximos[0]->cliente)->toBe('Rafa')
        ->and($proximos[1]->servicos)->toBe('Cabelo');
});

it('lista cada corte do mês com cliente, serviços e estilo, do mais recente ao mais antigo', function () {
    $degrade = EstiloDeCorte::factory()->create(['nome' => 'Degradê']);
    $cabelo = Servico::factory()->create(['nome' => 'Cabelo']);
    $barba = Servico::factory()->create(['nome' => 'Barba']);
    $ultimo = Atendimento::factory()->for($this->eduardo)->create(['data' => '2026-09-18', 'hora' => '15:30', 'estilo_de_corte_id' => $degrade->id]);
    $ultimo->servicos()->attach([$cabelo->id => ['preco' => '30.00'], $barba->id => ['preco' => '20.00']]);
    Atendimento::factory()->for($this->eduardo)->create(['data' => '2026-09-18', 'hora' => null, 'cliente_id' => null]);
    Atendimento::factory()->for($this->eduardo)->create(['data' => '2026-09-02', 'hora' => '09:00']);
    Atendimento::factory()->for($this->eduardo)->create(['data' => '2026-08-30']);

    $cortes = app(CortesFeitosQuery::class)->handle($this->eduardo, CarbonImmutable::parse('2026-09-01'));

    expect(collect($cortes)->map(fn ($c) => [$c->data, $c->hora])->all())->toBe([['2026-09-18', '15:30'], ['2026-09-18', null], ['2026-09-02', '09:00']])
        ->and($cortes[0]->corte)->toBe('Degradê')
        ->and($cortes[0]->servicos)->toContain('Cabelo')->toContain('Barba')
        ->and($cortes[1]->cliente)->toBeNull();
});
