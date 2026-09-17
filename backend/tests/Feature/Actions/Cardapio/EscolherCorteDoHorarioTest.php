<?php

declare(strict_types=1);

use App\Actions\Cardapio\EscolherCorteDoHorario;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\EstiloDeCorte;

covers(EscolherCorteDoHorario::class);

it('grava o corte no horário marcado ou atendido e limpa com null', function () {
    $estilo = EstiloDeCorte::factory()->create();
    $marcado = Agendamento::factory()->create();
    $atendido = Agendamento::factory()->atendido()->create();

    app(EscolherCorteDoHorario::class)->handle($marcado, $estilo);
    app(EscolherCorteDoHorario::class)->handle($atendido, $estilo);

    expect($marcado->refresh()->estilo_de_corte_id)->toBe($estilo->id)
        ->and($atendido->refresh()->estilo_de_corte_id)->toBe($estilo->id);

    app(EscolherCorteDoHorario::class)->handle($marcado, null);
    expect($marcado->refresh()->estilo_de_corte_id)->toBeNull();
});

it('recusa horário cancelado', function () {
    expect(fn () => app(EscolherCorteDoHorario::class)->handle(Agendamento::factory()->cancelado()->create(), EstiloDeCorte::factory()->create()))
        ->toThrow(HorarioIndisponivel::class, 'Só dá para escolher o corte de horário marcado ou atendido.');
});
