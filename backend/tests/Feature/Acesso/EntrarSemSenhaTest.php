<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Acesso\EntrarSemSenhaController;
use App\Http\Requests\Acesso\EntrarSemSenhaRequest;
use App\Models\Profissional;
use App\Queries\Acesso\BarbeirosParaEntrarQuery;
use Inertia\Testing\AssertableInertia as Assert;

covers(EntrarSemSenhaController::class, EntrarSemSenhaRequest::class, BarbeirosParaEntrarQuery::class);

/**
 * O app do barbeiro (APP_AREA=barbeiro) entra sem senha: a tela de login vira "Quem é você?" e o
 * toque no nome entra como aquele barbeiro (o dono também). Quem não tem login e quem saiu da equipe ficam de fora.
 */
beforeEach(function () {
    config(['app.area' => 'barbeiro']);
});

it('troca o login pelo "Quem é você?" só com quem pode entrar sem senha', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro)->profissional;
    $dono = usuarioDaEquipe(Papel::Dono)->profissional;
    $barbeiro?->update(['nome' => 'Bruno']);
    $dono?->update(['nome' => 'Luan']);
    Profissional::factory()->create(['nome' => 'Sem Login']);
    Profissional::factory()->inativo()->create();

    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/quem-e-voce')
            ->has('barbeiros', 2)
            ->where('barbeiros.0.nome', 'Bruno')
            ->where('barbeiros.1.id', $dono?->id));
});

it('entra como o barbeiro escolhido e abre o Ranking', function () {
    $usuario = usuarioDaEquipe(Papel::Barbeiro);

    $this->post(route('acesso-livre.entrar', $usuario->profissional))
        ->assertRedirect(route('barbeiros.ranking'));

    $this->assertAuthenticatedAs($usuario);
});

it('não entra quem saiu da equipe nem fora do app do barbeiro', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $saiu = usuarioDaEquipe(Papel::Barbeiro);
    $saiu->profissional?->update(['ativo' => false]);

    $this->post(route('acesso-livre.entrar', $saiu->profissional))->assertForbidden();

    config(['app.area' => 'completa']);
    $this->post(route('acesso-livre.entrar', $barbeiro->profissional))->assertForbidden();
    $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->component('auth/login'));
    $this->assertGuest();
});
