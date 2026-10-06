<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\Periodo;
use App\Http\Controllers\MeuPainel\MeuPainelController;
use App\Http\Requests\MeuPainel\VerMeuPainelRequest;
use App\Models\Agendamento;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Despesa;
use App\Models\Meta;
use App\Models\Profissional;
use App\Models\RegraComissao;
use App\Models\RegraComissaoFaixa;
use App\Models\Servico;
use App\Models\User;
use App\Models\Venda;
use App\Policies\ProfissionalPolicy;
use App\Queries\MeuPainel\AgendaDeHojeDoBarbeiroQuery;
use App\Queries\MeuPainel\AtendimentosDoBarbeiroQuery;
use App\Queries\MeuPainel\FaixaDeComissaoQuery;
use App\Queries\MeuPainel\MeuPainelQuery;
use App\Queries\MeuPainel\ProducaoDoBarbeiroQuery;
use App\Support\JanelaDoMeuPainel;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    MeuPainelController::class,
    VerMeuPainelRequest::class,
    ProfissionalPolicy::class,
    MeuPainelQuery::class,
    ProducaoDoBarbeiroQuery::class,
    AtendimentosDoBarbeiroQuery::class,
    FaixaDeComissaoQuery::class,
    AgendaDeHojeDoBarbeiroQuery::class,
    JanelaDoMeuPainel::class,
);

/**
 * O exemplo de docs/negocio.md (05/10/2026): o Eduardo, com regra mensal de 50% a partir de 0 e
 * 60% a partir de 30, na segunda 05/10/2026.
 */
beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-05 10:00', 'America/Sao_Paulo'));

    $this->user = usuarioDaEquipe(Papel::Barbeiro);
    $this->eduardo = $this->user->profissional;
    $this->eduardo->update(['nome' => 'Eduardo']);
    RegraComissao::factory()->mensal()->create(['profissional_id' => $this->eduardo->id]);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $this->eduardo->id, 'a_partir_de' => 0, 'percentual' => '50.00']);
    RegraComissaoFaixa::factory()->create(['profissional_id' => $this->eduardo->id, 'a_partir_de' => 30, 'percentual' => '60.00']);

    $cabelo = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $barba = Servico::factory()->create(['nome' => 'Pezinho', 'preco' => '10.00']);
    $corte = fn (string $data, string $valor = '30.00', array $extra = []) => Atendimento::factory()
        ->for($this->eduardo)
        ->create(['data' => $data, 'valor' => $valor, ...$extra]);

    // Outubro: 8 atendimentos, 10 serviços, R$ 260 e R$ 10 de caixinha.
    foreach (['2026-10-01', '2026-10-01', '2026-10-03', '2026-10-03', '2026-10-05'] as $data) {
        $corte($data)->servicos()->attach($cabelo->id, ['preco' => '30.00']);
    }
    $corte('2026-10-01', '30.00', ['caixinha' => '10.00', 'cliente_id' => null, 'hora' => '09:00'])->servicos()->attach($cabelo->id, ['preco' => '30.00']);
    foreach (['2026-10-02', '2026-10-02'] as $data) {
        $corte($data, '40.00')->servicos()->attach([$cabelo->id => ['preco' => '30.00'], $barba->id => ['preco' => '10.00']]);
    }
    Venda::factory()->create(['vendedor_id' => $this->eduardo->id, 'data' => '2026-10-02', 'valor_total' => '25.00', 'comissao_valor' => '5.00']);
    Despesa::factory()->create(['profissional_id' => $this->eduardo->id, 'descontar_da_comissao' => true, 'data' => '2026-10-03', 'valor' => '20.00']);

    // Setembro: 6 até o dia 5, 2 na segunda 28/09 e 1 no dia 20.
    foreach (['2026-09-01', '2026-09-01', '2026-09-03', '2026-09-03', '2026-09-05', '2026-09-05', '2026-09-20', '2026-09-28', '2026-09-28'] as $data) {
        $corte($data);
    }

    // De outro barbeiro: não entra em nada do Eduardo.
    Atendimento::factory()->create(['data' => '2026-10-05', 'valor' => '99.00']);
});

it('abre o mês do barbeiro com cortes, serviços, faturado e a comparação no mesmo ponto do mês passado', function () {
    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'mes']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('meu/index')
            ->where('janela', 'mes')
            ->where('data', '2026-10-05')
            ->where('painel.barbeiro.nome', 'Eduardo')
            ->where('painel.producao.inicio', '2026-10-01')
            ->where('painel.producao.fim', '2026-10-31')
            ->where('painel.producao.atendimentos', 8)
            ->where('painel.producao.servicos', 10)
            ->where('painel.producao.faturadoCentavos', 26000)
            ->where('painel.producao.caixinhaCentavos', 1000)
            ->where('painel.producao.porDia.0', ['data' => '2026-10-01', 'atendimentos' => 3])
            ->where('painel.anterior.inicio', '2026-09-01')
            ->where('painel.anterior.fim', '2026-09-05')
            ->where('painel.anterior.atendimentos', 6)
            ->has('painel.atendimentos', 8)
            ->where('painel.atendimentos.0.data', '2026-10-05'));
});

it('mostra o ganho do mês igual ao acerto, com o acumulado dia a dia contra o mês passado', function () {
    $this->actingAs($this->user)->get(route('meu.painel'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.ganho.mes', '2026-10')
            ->where('painel.ganho.comissaoServicosCentavos', 13000)
            ->where('painel.ganho.comissaoProdutosCentavos', 500)
            ->where('painel.ganho.caixinhaCentavos', 1000)
            ->where('painel.ganho.valesCentavos', 2000)
            ->where('painel.ganho.totalCentavos', 12500)
            ->has('painel.ganho.dias', 5)
            ->where('painel.ganho.dias.0', ['dia' => 1, 'acumuladoCentavos' => 5500, 'mesPassadoCentavos' => 3000])
            ->where('painel.ganho.dias.2', ['dia' => 3, 'acumuladoCentavos' => 11000, 'mesPassadoCentavos' => 6000])
            ->where('painel.ganho.dias.4', ['dia' => 5, 'acumuladoCentavos' => 12500, 'mesPassadoCentavos' => 9000]));
});

it('diz a faixa de comissão, quantos faltam para a próxima e a meta do barbeiro', function () {
    Meta::factory()->create(['profissional_id' => $this->eduardo->id, 'periodo' => Periodo::Mensal, 'atendimentos' => 30]);

    $this->actingAs($this->user)->get(route('meu.painel'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.faixa.periodo', 'mensal')
            ->where('painel.faixa.atendimentos', 8)
            ->where('painel.faixa.percentual', '50.00')
            ->where('painel.faixa.proximoPercentual', '60.00')
            ->where('painel.faixa.faltam', 22)
            ->where('painel.meta.meta', 30)
            ->where('painel.meta.realizados', 8)
            ->where('painel.meta.faltam', 22));
});

it('na faixa mais alta não tem próxima e, sem regra, não tem faixa', function () {
    RegraComissaoFaixa::query()->where('profissional_id', $this->eduardo->id)->where('a_partir_de', 30)->update(['a_partir_de' => 5]);

    $this->actingAs($this->user)->get(route('meu.painel'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.faixa.percentual', '60.00')
            ->where('painel.faixa.proximoPercentual', null)
            ->where('painel.faixa.faltam', null)
            ->where('painel.meta', null));

    RegraComissaoFaixa::query()->where('profissional_id', $this->eduardo->id)->delete();
    RegraComissao::query()->where('profissional_id', $this->eduardo->id)->delete();

    $this->actingAs($this->user)->get(route('meu.painel'))
        ->assertInertia(fn (Assert $page) => $page->where('painel.faixa', null));
});

it('compara a semana e o dia com o mesmo ponto do período anterior', function () {
    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'semana']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.producao.inicio', '2026-10-05')
            ->where('painel.producao.fim', '2026-10-11')
            ->where('painel.producao.atendimentos', 1)
            ->where('painel.anterior.inicio', '2026-09-28')
            ->where('painel.anterior.fim', '2026-09-28')
            ->where('painel.anterior.atendimentos', 2));

    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'dia', 'data' => '2026-10-02']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.producao.atendimentos', 2)
            ->where('painel.producao.servicos', 4)
            ->where('painel.anterior.inicio', '2026-10-01')
            ->where('painel.anterior.atendimentos', 3)
            ->where('painel.atendimentos.0.servicos', ['Cabelo', 'Pezinho']));
});

it('compara um mês que já terminou inteiro com o mês anterior inteiro', function () {
    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'mes', 'data' => '2026-09-10']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.producao.atendimentos', 9)
            ->where('painel.anterior.inicio', '2026-08-01')
            ->where('painel.anterior.fim', '2026-08-31')
            ->where('painel.ganho.mes', '2026-09')
            ->has('painel.ganho.dias', 30));
});

it('lista o atendimento sem cadastro, do plano, infantil e com caixinha', function () {
    Atendimento::factory()->for($this->eduardo)->doPlano()->infantil()
        ->for(Cliente::factory()->state(['nome' => 'Joãozinho']))
        ->create(['data' => '2026-10-05', 'hora' => '11:30']);

    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'dia']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('painel.atendimentos', 2)
            ->where('painel.atendimentos.0.hora', '11:30')
            ->where('painel.atendimentos.0.cliente', 'Joãozinho')
            ->where('painel.atendimentos.0.formaPagamento', null)
            ->where('painel.atendimentos.0.valorCentavos', 2500)
            ->where('painel.atendimentos.0.infantil', true));

    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'dia', 'data' => '2026-10-01']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.atendimentos.0.hora', '10:00')
            ->where('painel.atendimentos.2.cliente', null)
            ->where('painel.atendimentos.2.caixinhaCentavos', 1000));
});

it('mostra a agenda de hoje só do barbeiro e sem os cancelados', function () {
    $as = fn (int $hora, int $dias = 0): array => [
        'inicio' => CarbonImmutable::parse('2026-10-05', 'America/Sao_Paulo')->addDays($dias)->setTime($hora, 0)->utc(),
        'fim' => CarbonImmutable::parse('2026-10-05', 'America/Sao_Paulo')->addDays($dias)->setTime($hora, 30)->utc(),
    ];
    Agendamento::factory()->for($this->eduardo)->for(Cliente::factory()->state(['nome' => 'Rafa']))->create($as(14));
    Agendamento::factory()->for($this->eduardo)->create([...$as(9), 'cliente_id' => null, 'observacao' => 'Kids']);
    Agendamento::factory()->for($this->eduardo)->cancelado()->create($as(16));
    Agendamento::factory()->for($this->eduardo)->create($as(14, 1));
    Agendamento::factory()->create($as(15));

    $this->actingAs($this->user)->get(route('meu.painel', ['data' => '2026-10-01']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('painel.agendaDeHoje', 2)
            ->where('painel.agendaDeHoje.0.inicio', '09:00')
            ->where('painel.agendaDeHoje.0.cliente', 'Kids')
            ->where('painel.agendaDeHoje.1.inicio', '14:00')
            ->where('painel.agendaDeHoje.1.cliente', 'Rafa')
            ->where('painel.agendaDeHoje.1.status', 'agendado'));
});

it('o dono que atende vê o próprio painel', function () {
    $dono = usuarioDaEquipe(Papel::Dono);
    $dono->profissional->update(['nome' => 'Luan', 'faz_atendimento' => true]);
    Atendimento::factory()->for($dono->profissional)->create(['data' => '2026-10-05']);

    $this->actingAs($dono)->get(route('meu.painel', ['janela' => 'dia']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('painel.barbeiro.nome', 'Luan')
            ->where('painel.producao.atendimentos', 1)
            ->where('painel.faixa', null));
});

it('recusa atendente e dono que não atende, e manda a conta pendente esperar liberação', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('meu.painel'))->assertForbidden();

    $dono = usuarioDaEquipe(Papel::Dono);
    $dono->profissional->update(['faz_atendimento' => false]);
    $this->actingAs($dono)->get(route('meu.painel'))->assertForbidden();

    $this->actingAs(User::factory()->create())->get(route('meu.painel'))->assertRedirect(route('acesso.aguardando'));

    Profissional::query()->whereKey($this->eduardo->id)->update(['ativo' => false]);
    $this->actingAs($this->user->fresh())->get(route('meu.painel'))->assertRedirect(route('acesso.aguardando'));
});

it('recusa janela inválida e data no futuro', function () {
    $this->actingAs($this->user)->get(route('meu.painel', ['janela' => 'ano']))->assertSessionHasErrors('janela');
    $this->actingAs($this->user)->get(route('meu.painel', ['data' => '2026-10-06']))->assertSessionHasErrors('data');
    $this->actingAs($this->user)->get(route('meu.painel', ['data' => '2026-02-30']))->assertSessionHasErrors('data');
});

it('pede login a quem não entrou', function () {
    $this->get(route('meu.painel'))->assertRedirect(route('login'));
});
