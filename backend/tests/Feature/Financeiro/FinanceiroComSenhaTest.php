<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Middleware\EsquecerSenhaDoFinanceiro;
use App\Http\Middleware\SenhaDoFinanceiro;
use Carbon\CarbonImmutable;

covers(SenhaDoFinanceiro::class, EsquecerSenhaDoFinanceiro::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-27 15:00:00', 'America/Sao_Paulo')));

it('pede a senha ao entrar no Financeiro e abre depois de confirmar', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('password.confirm'));
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password'])
        ->assertRedirect(route('financeiro.index'));
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
});

it('não pede de novo enquanto a pessoa está no Financeiro trocando de mês', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password']);
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();

    $this->travel(20)->minutes();

    $this->actingAs($dono)->get(route('financeiro.index', ['mes' => '2026-08']))->assertOk();
});

it('pede de novo quando volta ao Financeiro depois de ir para outra tela', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password']);
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();

    $this->actingAs($dono)->get(route('caixa.index'))->assertOk();

    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('password.confirm'));
});

it('o prefetch do menu não conta como sair do Financeiro', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password']);
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();

    $this->actingAs($dono)->withHeader('Purpose', 'prefetch')->get(route('caixa.index'));

    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
});

it('senha confirmada há mais tempo (outra tela de segurança) não libera o Financeiro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))
        ->withSession(['auth.password_confirmed_at' => now()->subMinutes(5)->unix()])
        ->get(route('financeiro.index'))
        ->assertRedirect(route('password.confirm'));
});

it('fechar o mês sem a senha volta para o Financeiro depois de confirmar', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('financeiro.fechar'), ['mes' => '2026-08'])
        ->assertRedirect(route('password.confirm'));
    $this->actingAs($dono)->post(route('password.confirm.store'), ['password' => 'password'])
        ->assertRedirect(route('financeiro.index'));
});

it('confirma a senha pelo modal (JSON): errada dá o erro, certa abre o Financeiro', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->postJson(route('password.confirm.store'), ['password' => 'errada'])
        ->assertStatus(422)
        ->assertJsonValidationErrors('password');
    $this->actingAs($dono)->get(route('financeiro.index'))->assertRedirect(route('password.confirm'));

    $this->actingAs($dono)->postJson(route('password.confirm.store'), ['password' => 'password'])->assertCreated();
    $this->actingAs($dono)->get(route('financeiro.index'))->assertOk();
});
