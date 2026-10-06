<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Middleware\SoMeuPainelNaAreaDoBarbeiro;
use Inertia\Testing\AssertableInertia as Assert;

covers(SoMeuPainelNaAreaDoBarbeiro::class);

/**
 * O segundo projeto da Vercel (APP_AREA=barbeiro) é o app do barbeiro: só o Meu painel, o login e
 * as configurações da conta abrem; o resto leva ao Meu painel (docs/negocio.md, 05/10/2026).
 */
beforeEach(function () {
    config(['app.area' => 'barbeiro']);
});

it('leva o início, o painel e as telas da barbearia para o Meu painel', function (string $rota) {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route($rota))
        ->assertRedirect(route('meu.painel'));
})->with(['home', 'dashboard', 'caixa.index', 'barbeiros.index', 'financeiro.index']);

it('abre o Meu painel, o login, o cadastro e as configurações da conta', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->actingAs($barbeiro)->get(route('meu.painel'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('meu/index')->where('areaDoBarbeiro', true));
    $this->actingAs($barbeiro)->get(route('profile.edit'))->assertOk();
    $this->actingAs($barbeiro)->get(route('acesso.aguardando'))->assertRedirect();

    auth()->logout();
    $this->get(route('login'))->assertOk();
    $this->get(route('register'))->assertOk();
    $this->get('/up')->assertOk();
});

it('recusa escrita nas telas da barbearia', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->post(route('caixa.abrir'))->assertNotFound();
});

it('no endereço principal não muda nada e o menu mostra o Meu painel a quem atende', function () {
    config(['app.area' => 'completa']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('areaDoBarbeiro', false)->where('verMeuPainel', true));
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('verMeuPainel', false));
});
