<?php

declare(strict_types=1);

use App\Actions\Agenda\GarantirVagaNaAgenda;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;
use Carbon\CarbonImmutable;

covers(GarantirVagaNaAgenda::class);

function naQuarta(string $hora): CarbonImmutable
{
    return CarbonImmutable::parse("2026-09-16 {$hora}", 'America/Sao_Paulo')->utc();
}

it('ignora só o horário indicado ao conferir conflito', function () {
    $barbeiro = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($barbeiro)->create(['dia_semana' => 3]);
    $proprio = Agendamento::factory()->for($barbeiro)->create(['inicio' => naQuarta('10:00'), 'fim' => naQuarta('11:00')]);
    Agendamento::factory()->for($barbeiro)->create(['inicio' => naQuarta('11:00'), 'fim' => naQuarta('11:30')]);

    app(GarantirVagaNaAgenda::class)->handle($barbeiro->id, naQuarta('10:30'), naQuarta('11:00'), ignorar: $proprio->id);

    expect(fn () => app(GarantirVagaNaAgenda::class)->handle($barbeiro->id, naQuarta('10:30'), naQuarta('11:00')))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.')
        ->and(fn () => app(GarantirVagaNaAgenda::class)->handle($barbeiro->id, naQuarta('10:30'), naQuarta('11:30'), ignorar: $proprio->id))
        ->toThrow(HorarioIndisponivel::class, 'Já tem cliente marcado neste horário.');
});
