<?php

declare(strict_types=1);

use App\Actions\Cadastros\SalvarJornada;
use App\Data\Cadastros\DiaDeJornadaData;
use App\Models\HorarioTrabalho;
use App\Models\Profissional;

covers(SalvarJornada::class);

it('troca a jornada inteira e não duplica ao salvar de novo', function () {
    $neto = Profissional::factory()->create();
    HorarioTrabalho::factory()->for($neto)->create(['dia_semana' => 2]);
    $dias = [
        new DiaDeJornadaData(1, true, '08:00', '17:00', '12:00', '13:00'),
        new DiaDeJornadaData(2, false, null, null, null, null),
    ];

    app(SalvarJornada::class)->handle($neto, $dias);
    app(SalvarJornada::class)->handle($neto, $dias);

    $salvos = HorarioTrabalho::query()->where('profissional_id', $neto->id)->get();
    expect($salvos)->toHaveCount(1)
        ->and($salvos[0]->dia_semana)->toBe(1)
        ->and(substr($salvos[0]->fim, 0, 5))->toBe('17:00');
});
