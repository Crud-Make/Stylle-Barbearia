<?php

declare(strict_types=1);

use App\Actions\Agenda\TrocarClienteDoHorario;
use App\Data\Agenda\TrocarClienteData;
use App\Data\SalvarClienteData;
use App\Enums\StatusAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\Cliente;

covers(TrocarClienteDoHorario::class);

it('põe um cliente cadastrado no horário, e repetir não muda nada', function () {
    $horario = Agendamento::factory()->create();
    $pedro = Cliente::factory()->create();

    app(TrocarClienteDoHorario::class)->handle($horario, new TrocarClienteData($pedro->id, null));
    app(TrocarClienteDoHorario::class)->handle($horario->refresh(), new TrocarClienteData($pedro->id, null));

    expect($horario->refresh()->cliente_id)->toBe($pedro->id);
});

it('cadastra o cliente novo e põe no horário', function () {
    $horario = Agendamento::factory()->create();
    $antes = Cliente::query()->count();

    app(TrocarClienteDoHorario::class)->handle($horario, new TrocarClienteData(null, new SalvarClienteData('Rafa', null, null, '09-18')));

    expect(Cliente::query()->count())->toBe($antes + 1)
        ->and($horario->refresh()->cliente?->nome)->toBe('Rafa');
});

it('recusa trocar o cliente de horário que já não está marcado', function () {
    $horario = Agendamento::factory()->create(['status' => StatusAgendamento::Faltou]);

    app(TrocarClienteDoHorario::class)->handle($horario, new TrocarClienteData(Cliente::factory()->create()->id, null));
})->throws(HorarioIndisponivel::class, 'Só dá para trocar o cliente de horário ainda marcado.');
