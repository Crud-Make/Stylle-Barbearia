<?php

declare(strict_types=1);

use App\Actions\Financeiro\DefinirSenhaDoFinanceiro;
use App\Data\Financeiro\SenhaDoFinanceiroData;
use App\Models\Configuracao;
use Illuminate\Support\Facades\Hash;

covers(DefinirSenhaDoFinanceiro::class, Configuracao::class);

it('guarda a senha do Financeiro cifrada, nunca em texto', function () {
    app(DefinirSenhaDoFinanceiro::class)->handle(new SenhaDoFinanceiroData(senha: '1234'));

    $hash = Configuracao::senhaDoFinanceiro();

    expect($hash)->not->toBeNull()->not->toContain('1234')
        ->and(Hash::check('1234', $hash ?? ''))->toBeTrue();
});

it('trocar a senha substitui a anterior', function () {
    $acao = app(DefinirSenhaDoFinanceiro::class);
    $acao->handle(new SenhaDoFinanceiroData(senha: '1234'));
    $acao->handle(new SenhaDoFinanceiroData(senha: 'nova-senha'));

    expect(Configuracao::query()->whereKey(Configuracao::SENHA_DO_FINANCEIRO)->count())->toBe(1)
        ->and(Hash::check('nova-senha', Configuracao::senhaDoFinanceiro() ?? ''))->toBeTrue()
        ->and(Hash::check('1234', Configuracao::senhaDoFinanceiro() ?? ''))->toBeFalse();
});

it('sem senha criada, não há hash', function () {
    expect(Configuracao::senhaDoFinanceiro())->toBeNull();
});
