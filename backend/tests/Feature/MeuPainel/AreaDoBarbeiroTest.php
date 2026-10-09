<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Middleware\SoMeuPainelNaAreaDoBarbeiro;
use App\Models\Profissional;
use Inertia\Testing\AssertableInertia as Assert;

covers(SoMeuPainelNaAreaDoBarbeiro::class);

/**
 * O segundo projeto da Vercel (APP_AREA=barbeiro) é o app do barbeiro: abrem o Ranking, os
 * Barbeiros, a Agenda, o Meu painel e o login sem senha; conta, senha e o resto levam ao Ranking
 * (docs/negocio.md, 05/10 e 08/10/2026).
 */
beforeEach(function () {
    config(['app.area' => 'barbeiro']);
});

it('leva o início, o painel e as telas da barbearia para o Ranking', function (string $rota) {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route($rota))
        ->assertRedirect(route('barbeiros.ranking'));
})->with(['home', 'dashboard', 'caixa.index', 'financeiro.index']);

it('abre o Ranking, os Barbeiros e a tela de cada barbeiro', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->actingAs($barbeiro)->get(route('barbeiros.ranking'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('barbeiros/ranking')->where('areaDoBarbeiro', true));
    $this->actingAs($barbeiro)->get(route('barbeiros.index'))
        ->assertInertia(fn (Assert $page) => $page->component('barbeiros/index'));
    $this->actingAs($barbeiro)->get(route('barbeiros.show', $barbeiro->profissional))
        ->assertInertia(fn (Assert $page) => $page->component('barbeiros/show')->where('podeTrocarFoto', true));
});

it('abre o Meu painel e o login, mas não a conta, a senha nem o cadastro', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->actingAs($barbeiro)->get(route('meu.painel'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('meu/index')->where('areaDoBarbeiro', true));
    $this->actingAs($barbeiro)->get(route('profile.edit'))->assertRedirect(route('barbeiros.ranking'));
    $this->actingAs($barbeiro)->get(route('security.edit'))->assertRedirect(route('barbeiros.ranking'));
    $this->actingAs($barbeiro)->patch(route('profile.update'))->assertNotFound();
    $this->actingAs($barbeiro)->get(route('acesso.aguardando'))->assertRedirect();

    auth()->logout();
    $this->get(route('login'))->assertOk();
    $this->get(route('register'))->assertRedirect(route('barbeiros.ranking'));
    $this->get('/up')->assertOk();
});

it('abre a Agenda no app, com o barbeiro marcando só na própria coluna', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->actingAs($barbeiro)->get(route('agenda.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('agenda/index')
            ->where('areaDoBarbeiro', true)
            ->where('soNaColuna', $barbeiro->profissional?->id));
    $this->actingAs($barbeiro)->post(route('agenda.marcar'), ['profissional_id' => Profissional::factory()->create()->id])
        ->assertForbidden();
});

it('recusa escrita nas telas da barbearia, inclusive indicação no Ranking', function () {
    $dono = usuarioDaEquipe(Papel::Dono);

    $this->actingAs($dono)->post(route('caixa.abrir'))->assertNotFound();
    $this->actingAs($dono)->post(route('indicacoes.store'))->assertNotFound();
});

it('no endereço principal não muda nada e o menu mostra o Meu painel a quem atende', function () {
    config(['app.area' => 'completa']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('areaDoBarbeiro', false)->where('verMeuPainel', true));
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('verMeuPainel', false));
});
