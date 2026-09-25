<?php

declare(strict_types=1);

use App\Actions\Indicacoes\ApagarIndicacao;
use App\Models\Indicacao;

covers(ApagarIndicacao::class);

it('apaga só a indicação escolhida', function () {
    $errada = Indicacao::factory()->create();
    $certa = Indicacao::factory()->create();

    app(ApagarIndicacao::class)->handle($errada);

    expect(Indicacao::query()->pluck('id')->all())->toBe([$certa->id]);
});
