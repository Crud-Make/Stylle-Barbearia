<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Models\Profissional;
use App\Models\User;
use App\Policies\PainelPolicy;
use Inertia\Testing\AssertableInertia as Assert;

/*
|--------------------------------------------------------------------------
| Painel do dia: quem entra (PD-14) e quem é barrado
|--------------------------------------------------------------------------
|
| A regra é a D4 da spec: o painel é da equipe ativa (dono, atendente, barbeiro). Login sem
| profissional vinculado, ou com o profissional desativado, não vê nada da barbearia. O que
| cada papel enxerga dentro do painel está em PainelControllerTest.
|
*/

// PD-14
it('barra quem não é da equipe: redirect ao login sem sessão e espera sem profissional vinculado', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('acesso.aguardando'));
});

// PD-14
it('manda para a espera o profissional desativado', function () {
    $user = User::factory()->create();
    Profissional::factory()->for($user)->inativo()->create(['papel' => Papel::Barbeiro]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('acesso.aguardando'));
});

// PD-11, PD-12, PD-13
it('libera o painel a todo papel ativo da equipe', function (Papel $papel) {
    $this->actingAs(usuarioDaEquipe($papel))
        ->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('painel/index'));
})->with([Papel::Dono, Papel::Atendente, Papel::Barbeiro]);

// PD-14
it('a PainelPolicy nega quem não tem papel e permite a equipe ativa', function () {
    $policy = new PainelPolicy;

    expect($policy->ver(User::factory()->create()))->toBeFalse()
        ->and($policy->ver(usuarioDaEquipe(Papel::Dono)))->toBeTrue()
        ->and($policy->ver(usuarioDaEquipe(Papel::Atendente)))->toBeTrue()
        ->and($policy->ver(usuarioDaEquipe(Papel::Barbeiro)))->toBeTrue();
});
