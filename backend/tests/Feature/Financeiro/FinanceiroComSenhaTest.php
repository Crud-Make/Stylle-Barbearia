<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Financeiro\FinanceiroController;
use Carbon\CarbonImmutable;

covers(FinanceiroController::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-27 15:00:00', 'America/Sao_Paulo')));

it('pede a senha do login antes de mostrar o Financeiro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('financeiro.index'))
        ->assertRedirect(route('password.confirm'));
});

it('mostra o Financeiro com a senha confirmada há menos de 15 minutos', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->withSession(['auth.password_confirmed_at' => now()->subMinutes(14)->unix()])
        ->get(route('financeiro.index'))
        ->assertOk();
});

it('pede a senha de novo depois de 15 minutos', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->withSession(['auth.password_confirmed_at' => now()->subMinutes(16)->unix()])
        ->get(route('financeiro.index'))
        ->assertRedirect(route('password.confirm'));
});

it('também pede a senha para fechar o mês', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('financeiro.fechar'), ['mes' => '2026-08'])
        ->assertRedirect(route('password.confirm'));
});

it('confirmar a senha leva de volta ao Financeiro', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->get(route('financeiro.index'));
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password'])
        ->assertRedirect(route('financeiro.index'));
});
