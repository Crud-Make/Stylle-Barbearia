<?php

declare(strict_types=1);

use App\Actions\Caixa\AbrirCaixa;
use App\Data\Caixa\AbrirCaixaData;
use App\Models\Caixa;
use App\Models\User;
use Carbon\CarbonImmutable;

covers(AbrirCaixa::class);

it('abre o caixa do dia e não duplica no segundo envio', function () {
    $user = User::factory()->create();
    $dados = new AbrirCaixaData(data: CarbonImmutable::parse('2026-09-16'), valorAbertura: '150.00');

    $primeiro = app(AbrirCaixa::class)->handle($dados, $user);
    $segundo = app(AbrirCaixa::class)->handle(new AbrirCaixaData(data: CarbonImmutable::parse('2026-09-16'), valorAbertura: '999.00'), $user);

    expect($segundo->id)->toBe($primeiro->id)
        ->and($primeiro->refresh()->valor_abertura)->toBe('150.00')
        ->and($primeiro->aberto_por)->toBe($user->id)
        ->and(Caixa::query()->count())->toBe(1);
});
