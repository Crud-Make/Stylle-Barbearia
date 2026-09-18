<?php

declare(strict_types=1);

use App\Actions\Cadastros\RecusarAcesso;
use App\Exceptions\AcessoIndisponivel;
use App\Models\Profissional;
use App\Models\User;

covers(RecusarAcesso::class);

it('apaga a conta que esperava liberação', function () {
    $conta = User::factory()->create();

    app(RecusarAcesso::class)->handle($conta);

    expect(User::query()->find($conta->id))->toBeNull();
});

it('não apaga conta já liberada', function () {
    $conta = User::factory()->create();
    Profissional::factory()->for($conta)->create();

    expect(fn () => app(RecusarAcesso::class)->handle($conta))
        ->toThrow(AcessoIndisponivel::class, 'Essa conta já foi liberada.');

    expect(User::query()->find($conta->id))->not->toBeNull();
});
