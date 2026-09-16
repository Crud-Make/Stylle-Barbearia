<?php

declare(strict_types=1);

use App\Actions\Agenda\AlterarSituacaoDoHorario;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;

covers(AlterarSituacaoDoHorario::class);

it('dá falta num horário marcado e não mexe em horário que já saiu de agendado', function () {
    $marcado = Agendamento::factory()->create();
    $atendido = Agendamento::factory()->atendido()->create();

    app(AlterarSituacaoDoHorario::class)->handle($marcado, StatusAgendamento::Faltou);
    app(AlterarSituacaoDoHorario::class)->handle($atendido, StatusAgendamento::Cancelado);

    expect($marcado->refresh()->status)->toBe(StatusAgendamento::Faltou)
        ->and($atendido->refresh()->status)->toBe(StatusAgendamento::Atendido);
});
