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
 * toque no nome entra como aquele barbeiro. O dono, quem não tem login e quem saiu da equipe ficam de fora.
 */
beforeEach(function () {
    config(['app.area' => 'barbeiro']);
});

it('troca o login pelo "Quem é você?" só com quem pode entrar sem senha', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro)->profissional;
    usuarioDaEquipe(Papel::Dono);
    Profissional::factory()->create(['nome' => 'Sem Login']);
    Profissional::factory()->inativo()->create();

    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('auth/quem-e-voce')
            ->has('barbeiros', 1)
            ->where('barbeiros.0.id', $barbeiro?->id)
            ->where('barbeiros.0.nome', $barbeiro?->nome));
});

it('entra como o barbeiro escolhido e abre o Ranking', function () {
    $usuario = usuarioDaEquipe(Papel::Barbeiro);

    $this->post(route('acesso-livre.entrar', $usuario->profissional))
        ->assertRedirect(route('barbeiros.ranking'));

    $this->assertAuthenticatedAs($usuario);
});

it('não entra como o dono nem fora do app do barbeiro', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);

    $this->post(route('acesso-livre.entrar', $dono->profissional))->assertForbidden();

    config(['app.area' => 'completa']);
    $this->post(route('acesso-livre.entrar', $barbeiro->profissional))->assertForbidden();
    $this->get(route('login'))->assertInertia(fn (Assert $page) => $page->component('auth/login'));
    $this->assertGuest();
});
