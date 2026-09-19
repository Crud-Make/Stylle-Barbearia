<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Requests\Cadastros\VerProfissionalRequest;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Profissional;
use App\Models\User;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(VerProfissionalRequest::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 10:00', 'America/Sao_Paulo'));
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Atendimento::factory()->for($this->eduardo)->for(Cliente::factory()->state(['nome' => 'Rafa']))->create(['data' => '2026-09-18']);
    Atendimento::factory()->for($this->eduardo)->for(Cliente::factory()->state(['nome' => 'Bruno']))->create(['data' => '2026-08-05']);
});

it('abre no mês de hoje com os clientes que o barbeiro atendeu', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('profissionais.show', $this->eduardo))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/profissionais/show')
            ->where('profissional.nome', 'Eduardo')
            ->where('cortes.mes', '2026-09')
            ->where('cortes.cortes', 1)
            ->where('cortes.clientes.0.nome', 'Rafa'));
});

it('mostra o mês pedido e recusa mês inválido ou quem não é da equipe', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('profissionais.show', [$this->eduardo, 'mes' => '2026-08']))
        ->assertInertia(fn (Assert $page) => $page->where('cortes.mes', '2026-08')->where('cortes.clientes.0.nome', 'Bruno'));

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('profissionais.show', [$this->eduardo, 'mes' => '2026-13']))
        ->assertSessionHasErrors('mes');
    $this->actingAs(User::factory()->create())->get(route('profissionais.show', $this->eduardo))
        ->assertForbidden();
});
