<?php

declare(strict_types=1);

use App\Models\Profissional;
use App\Queries\Agenda\AgendaDoDiaQuery;
use Carbon\CarbonImmutable;

covers(AgendaDoDiaQuery::class);

it('gives each barber column the public URL of the photo, or null without photo', function () {
    $disco = discoDeFotosFalso();
    Profissional::factory()->create(['nome' => 'Eduardo', 'foto_path' => 'profissionais/eduardo.png']);
    Profissional::factory()->create(['nome' => 'Neto']);

    $barbeiros = app(AgendaDoDiaQuery::class)->handle(CarbonImmutable::parse('2026-09-16'))->barbeiros;

    expect($barbeiros)->toHaveCount(2)
        ->and($barbeiros[0])
        ->nome->toBe('Eduardo')
        ->fotoUrl->toBe($disco->url('profissionais/eduardo.png'))
        ->and($barbeiros[1])
        ->nome->toBe('Neto')
        ->fotoUrl->toBeNull();
});
