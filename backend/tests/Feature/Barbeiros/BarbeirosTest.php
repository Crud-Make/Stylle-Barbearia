<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Barbeiros\BarbeiroController;
use App\Http\Requests\Barbeiros\VerMesDosBarbeirosRequest;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\User;
use App\Models\Venda;
use App\Policies\ProfissionalPolicy;
use App\Queries\Cadastros\MesDoBarbeiroQuery;
use App\Queries\Cadastros\ProdutosVendidosQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(BarbeiroController::class, VerMesDosBarbeirosRequest::class, ProfissionalPolicy::class, MesDoBarbeiroQuery::class, ProdutosVendidosQuery::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-19 10:00', 'America/Sao_Paulo'));
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);
    Atendimento::factory()->for($this->eduardo)->for(Cliente::factory()->state(['nome' => 'Rafa']))->create(['data' => '2026-09-18', 'valor' => '35.00']);
    Atendimento::factory()->for($this->eduardo)->for(Cliente::factory()->state(['nome' => 'Bruno']))->create(['data' => '2026-08-05', 'valor' => '50.00']);
});

it('lista os barbeiros do mês com cortes, atendimentos com cadastro e faturado para o dono', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('barbeiros/index')
            ->where('mes', '2026-09')
            ->where('barbeiros.0.nome', 'Eduardo')
            ->where('barbeiros.0.cortes', 1)
            ->where('barbeiros.0.comCadastro', 1)
            ->where('barbeiros.0.faturadoCentavos', 3500)
            ->where('barbeiros.0.agenda.marcados', 0));
});

it('esconde o faturado do atendente e, do barbeiro, mostra só o próprio', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('barbeiros.index'))
        ->assertInertia(fn (Assert $page) => $page->where('barbeiros.0.faturadoCentavos', null));

    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $this->actingAs($barbeiro)->get(route('barbeiros.show', $this->eduardo))
        ->assertInertia(fn (Assert $page) => $page->where('cortes.faturadoCentavos', null));
    $this->actingAs($barbeiro)->get(route('barbeiros.show', $barbeiro->profissional))
        ->assertInertia(fn (Assert $page) => $page->where('cortes.faturadoCentavos', 0));
});

it('abre a tela do barbeiro no mês de hoje com os clientes que ele atendeu', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.show', $this->eduardo))
        ->assertInertia(fn (Assert $page) => $page
            ->component('barbeiros/show')
            ->where('profissional.nome', 'Eduardo')
            ->where('cortes.mes', '2026-09')
            ->where('cortes.cortes', 1)
            ->where('cortes.faturadoCentavos', 3500)
            ->where('cortes.clientes.0.nome', 'Rafa')
            ->where('produtosVendidos', [])
            ->where('proximos', [])
            ->where('cortesFeitos.0.cliente', 'Rafa'));
});

it('mostra o mês pedido e recusa mês inválido ou quem não é da equipe', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.show', [$this->eduardo, 'mes' => '2026-08']))
        ->assertInertia(fn (Assert $page) => $page->where('cortes.mes', '2026-08')->where('cortes.clientes.0.nome', 'Bruno'));

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.index', ['mes' => '2026-13']))
        ->assertSessionHasErrors('mes');
    $this->actingAs(User::factory()->create())->get(route('barbeiros.index'))
        ->assertForbidden();
});

it('mostra os produtos que o barbeiro vendeu no mês, somados por produto, e esconde o valor de quem não pode ver', function () {
    $pomada = Produto::factory()->create(['nome' => 'Pomada']);
    Venda::factory()->for($pomada)->for(Cliente::factory()->state(['nome' => 'Caio']))->create(['vendedor_id' => $this->eduardo->id, 'data' => '2026-09-10', 'quantidade' => 2, 'valor_total' => '60.00']);
    Venda::factory()->for($pomada)->create(['vendedor_id' => $this->eduardo->id, 'cliente_id' => null, 'data' => '2026-09-12', 'quantidade' => 1, 'valor_total' => '30.00']);
    Venda::factory()->for($pomada)->create(['vendedor_id' => $this->eduardo->id, 'data' => '2026-08-12', 'quantidade' => 5, 'valor_total' => '150.00']);
    Venda::factory()->for($pomada)->create(['vendedor_id' => Profissional::factory(), 'data' => '2026-09-12', 'quantidade' => 4, 'valor_total' => '120.00']);
    Venda::factory()->for(Produto::factory()->expositor())->create(['vendedor_id' => $this->eduardo->id, 'data' => '2026-09-12', 'quantidade' => 1, 'valor_total' => '5.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Dono))->get(route('barbeiros.show', $this->eduardo))
        ->assertInertia(fn (Assert $page) => $page
            ->has('produtosVendidos', 1)
            ->where('produtosVendidos.0.produto', 'Pomada')
            ->where('produtosVendidos.0.quantidade', 3)
            ->where('produtosVendidos.0.totalCentavos', 9000)
            ->has('produtosVendidos.0.vendas', 2)
            ->where('produtosVendidos.0.vendas.0.data', '2026-09-12')
            ->where('produtosVendidos.0.vendas.0.cliente', null)
            ->where('produtosVendidos.0.vendas.1.cliente', 'Caio')
            ->where('produtosVendidos.0.vendas.1.quantidade', 2)
            ->where('produtosVendidos.0.vendas.1.totalCentavos', 6000));

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('barbeiros.show', $this->eduardo))
        ->assertInertia(fn (Assert $page) => $page
            ->where('produtosVendidos.0.quantidade', 3)
            ->where('produtosVendidos.0.totalCentavos', null)
            ->where('produtosVendidos.0.vendas.1.cliente', 'Caio')
            ->where('produtosVendidos.0.vendas.1.totalCentavos', null));
});
