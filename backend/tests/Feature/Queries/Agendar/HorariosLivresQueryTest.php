<?php

declare(strict_types=1);

use App\Models\Agendamento;
use App\Models\BloqueioAgenda;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Agendar\HorariosLivresQuery;
use Carbon\CarbonImmutable;

covers(HorariosLivresQuery::class);

function horarioDoDia(string $hora): CarbonImmutable
{
    return CarbonImmutable::parse("2026-09-17 {$hora}", 'America/Sao_Paulo')->utc();
}

beforeEach(function () {
    // Quarta, 16/09, 10h. O dia consultado é quinta, 17/09 (dia_semana 4).
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 4, 'inicio' => '09:00', 'fim' => '14:00']);
    $this->corte = Servico::factory()->create(['duracao_min' => 60]);
    $this->quinta = CarbonImmutable::parse('2026-09-17', 'America/Sao_Paulo');
});

it('oferece de 15 em 15 minutos só onde o serviço cabe inteiro', function () {
    Agendamento::factory()->for($this->barbeiro)->create(['inicio' => horarioDoDia('09:30'), 'fim' => horarioDoDia('10:00')]);
    Agendamento::factory()->for($this->barbeiro)->cancelado()->create(['inicio' => horarioDoDia('13:00'), 'fim' => horarioDoDia('14:00')]);
    BloqueioAgenda::factory()->for($this->barbeiro)->create(['inicio' => horarioDoDia('10:30'), 'fim' => horarioDoDia('11:00')]);

    $livres = app(HorariosLivresQuery::class)->handle($this->barbeiro->id, $this->quinta, [$this->corte->id]);

    // Sem almoço fixo; o cancelado das 13h não ocupa; 14h é o fim da jornada.
    expect($livres)->toBe(['11:00', '11:15', '11:30', '11:45', '12:00', '12:15', '12:30', '12:45', '13:00']);
});

it('esconde o que começa em menos de 1 hora', function () {
    HorarioTrabalho::factory()->for($this->barbeiro)->create(['dia_semana' => 3, 'inicio' => '09:00', 'fim' => '12:00']);

    $livres = app(HorariosLivresQuery::class)->handle($this->barbeiro->id, CarbonImmutable::parse('2026-09-16', 'America/Sao_Paulo'), [$this->corte->id]);

    expect($livres)->toBe(['11:00']);
});

it('não oferece nada sem barbeiro, sem serviço, na folga ou fora da janela', function (?string $dia, bool $comBarbeiro, bool $comServico) {
    $livres = app(HorariosLivresQuery::class)->handle(
        $comBarbeiro ? $this->barbeiro->id : null,
        $dia === null ? null : CarbonImmutable::parse($dia, 'America/Sao_Paulo'),
        $comServico ? [$this->corte->id] : [],
    );

    expect($livres)->toBe([]);
})->with([
    'sem barbeiro' => ['2026-09-17', false, true],
    'sem dia' => [null, true, true],
    'sem serviço' => ['2026-09-17', true, false],
    'folga (sexta)' => ['2026-09-18', true, true],
    'depois dos 14 dias' => ['2026-10-01', true, true],
]);

it('esconde o horário guardado esperando Pix enquanto a reserva vale', function () {
    horarioGuardadoPeloLink($this->barbeiro, '2026-09-17 09:00', minutos: 10);
    $livres = fn (): array => app(HorariosLivresQuery::class)->handle($this->barbeiro->id, $this->quinta, [$this->corte->id]);

    expect($livres())->not->toContain('09:00')->not->toContain('08:45');

    $this->travel(11)->minutes();

    expect($livres())->toContain('09:00');
});
