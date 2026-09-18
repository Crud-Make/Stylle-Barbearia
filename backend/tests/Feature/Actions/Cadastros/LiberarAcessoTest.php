<?php

declare(strict_types=1);

use App\Actions\Cadastros\LiberarAcesso;
use App\Exceptions\AcessoIndisponivel;
use App\Models\Profissional;
use App\Models\User;

covers(LiberarAcesso::class, AcessoIndisponivel::class);

it('liga a conta pendente ao profissional escolhido', function () {
    $conta = User::factory()->create();
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);

    app(LiberarAcesso::class)->handle($conta, $eduardo);

    expect($eduardo->refresh()->user_id)->toBe($conta->id)
        ->and($conta->refresh()->papel())->toBe($eduardo->papel);
});

it('recusa profissional que já tem conta', function () {
    $conta = User::factory()->create();
    $eduardo = Profissional::factory()->for(User::factory())->create(['nome' => 'Eduardo']);

    expect(fn () => app(LiberarAcesso::class)->handle($conta, $eduardo))
        ->toThrow(AcessoIndisponivel::class, 'Eduardo já tem uma conta ligada.');
});

it('recusa conta que já foi liberada para outro profissional', function () {
    $conta = User::factory()->create();
    Profissional::factory()->for($conta)->create();
    $neto = Profissional::factory()->create(['nome' => 'Neto']);

    expect(fn () => app(LiberarAcesso::class)->handle($conta, $neto))
        ->toThrow(AcessoIndisponivel::class, 'Essa conta já foi liberada.');

    expect($neto->refresh()->user_id)->toBeNull();
});

it('recusa profissional desativado', function () {
    $conta = User::factory()->create();
    $antigo = Profissional::factory()->create(['nome' => 'Kevi', 'ativo' => false]);

    expect(fn () => app(LiberarAcesso::class)->handle($conta, $antigo))
        ->toThrow(AcessoIndisponivel::class, 'Kevi está desativado na equipe.');
});
