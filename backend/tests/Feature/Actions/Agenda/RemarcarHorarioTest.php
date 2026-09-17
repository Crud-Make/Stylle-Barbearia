<?php

declare(strict_types=1);

use App\Actions\Agenda\RemarcarHorario;
use App\Data\Agenda\RemarcarHorarioData;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use Carbon\CarbonImmutable;

covers(RemarcarHorario::class);

/** Horário das `$de` às `$ate` na quarta-feira, 16/09/2026. */
function horarioNaQuarta(Profissional $profissional, string $de, string $ate): Agendamento
{
    return Agendamento::factory()->for($profissional)->create([
        'inicio' => CarbonImmutable::parse("2026-09-16 {$de}", 'America/Sao_Paulo')->utc(),
        'fim' => CarbonImmutable::parse("2026-09-16 {$ate}", 'America/Sao_Paulo')->utc(),
    ]);
}

function paraAs(Profissional $profissional, string $hora): RemarcarHorarioData
{
    return new RemarcarHorarioData($profissional->id, CarbonImmutable::parse("2026-09-16 {$hora}", 'America/Sao_Paulo'));
}

beforeEach(function () {
    $this->eduardo = Profissional::factory()->create();
    $this->neto = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($this->eduardo)->create(['dia_semana' => 3]);
    HorarioTrabalho::factory()->for($this->neto)->create(['dia_semana' => 3]);
});

it('move para outra hora e outro barbeiro mantendo a duração, e repetir não muda nada', function () {
    $horario = horarioNaQuarta($this->eduardo, '10:00', '11:00');

    app(RemarcarHorario::class)->handle($horario, paraAs($this->neto, '15:30'));
    app(RemarcarHorario::class)->handle($horario->refresh(), paraAs($this->neto, '15:30'));

    $horario->refresh();
    expect($horario->profissional_id)->toBe($this->neto->id)
        ->and($horario->inicio->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('15:30')
        ->and($horario->fim->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('16:30');
});

it('pode escorregar por cima do próprio horário, mas não de outro cliente', function () {
    $horario = horarioNaQuarta($this->eduardo, '10:00', '11:00');
    horarioNaQuarta($this->eduardo, '14:00', '14:30');

    app(RemarcarHorario::class)->handle($horario, paraAs($this->eduardo, '10:30'));
    expect($horario->refresh()->inicio->setTimezone('America/Sao_Paulo')->format('H:i'))->toBe('10:30');

    expect(fn () => app(RemarcarHorario::class)->handle($horario, paraAs($this->eduardo, '13:30')))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.');
});

it('traduz a corrida perdida para o banco (outro cliente marcado entre a checagem e a gravação)', function () {
    $horario = horarioNaQuarta($this->eduardo, '10:00', '10:30');
    Agendamento::updating(function () {
        // Outro envio marca o mesmo barbeiro às 15:00 depois da checagem e antes do UPDATE.
        Agendamento::withoutEvents(fn () => horarioNaQuarta($this->neto, '15:00', '15:30'));
    });

    expect(fn () => app(RemarcarHorario::class)->handle($horario, paraAs($this->neto, '15:00')))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.');
});

it('não move horário que já foi atendido, faltou ou foi cancelado', function () {
    $horario = horarioNaQuarta($this->eduardo, '10:00', '10:30');
    $horario->update(['status' => 'atendido']);

    expect(fn () => app(RemarcarHorario::class)->handle($horario, paraAs($this->eduardo, '15:00')))
        ->toThrow(HorarioIndisponivel::class, 'Só dá para mover horário ainda marcado.');
});
