<?php

declare(strict_types=1);

use App\Actions\Caixa\RegistrarAtendimento;
use App\Actions\Combos\UsarCombo;
use App\Enums\Papel;
use App\Http\Controllers\Cadastros\ClienteController;
use App\Http\Controllers\Planos\AssinaturaController;
use App\Http\Requests\Planos\AlterarAssinaturaRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Plano;
use App\Models\Profissional;
use App\Models\Servico;
use App\Policies\AssinaturaPolicy;
use App\Queries\Combos\CombosAVendaQuery;
use App\Queries\Combos\CombosDosClientesQuery;
use App\Queries\Planos\OpcoesDoPlanoQuery;
use App\Queries\Planos\PlanosAtivosQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(
    ClienteController::class, AssinaturaController::class, AlterarAssinaturaRequest::class, AssinaturaPolicy::class,
    PlanosAtivosQuery::class, OpcoesDoPlanoQuery::class, UsarCombo::class, RegistrarAtendimento::class,
    CombosDosClientesQuery::class, CombosAVendaQuery::class,
);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-05 10:00:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-10-05']);
    $this->luan = Profissional::factory()->create(['nome' => 'Luan', 'papel' => Papel::Barbeiro]);
    $this->cabelo = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $this->barba = Servico::factory()->create(['nome' => 'Barba', 'preco' => '25.00']);
    $this->sobrancelha = Servico::factory()->create(['nome' => 'Sobrancelha', 'preco' => '10.00']);
    // Os planos vêm da migration; os serviços (e o saldo de cada um) são deste teste.
    $this->master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();
    $this->master->servicos()->attach([$this->cabelo->id => ['quantidade' => 4], $this->barba->id => ['quantidade' => 4]]);
    $this->joao = Cliente::factory()->create(['nome' => 'João']);
});

function planoDoJoao(): Assinatura
{
    return Assinatura::factory()->create([
        'plano_id' => test()->master->id, 'cliente_id' => test()->joao->id, 'vendedor_id' => test()->luan->id,
        'inicio' => '2026-10-05', 'fim' => '2026-11-04', 'valor_pago' => '200.00',
    ]);
}

/**
 * @return array<string, mixed>
 */
function atendimentoDoPlano(Assinatura $plano, array $campos = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(), 'profissional_id' => test()->luan->id, 'cliente_id' => test()->joao->id,
        'servicos' => [test()->cabelo->id], 'valor' => '0', 'forma_pagamento' => '', 'assinatura_id' => $plano->id,
        ...$campos,
    ];
}

it('a aba Do plano lista os clientes com plano ativo e o saldo de cada serviço', function () {
    $plano = planoDoJoao();
    $plano->usos()->create(['data' => '2026-10-05', 'servico_id' => $this->cabelo->id]);
    Assinatura::factory()->create(['plano_id' => $this->master->id, 'inicio' => '2026-08-01', 'fim' => '2026-09-01']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('clientes.index', ['aba' => 'plano']))
        ->assertInertia(fn (Assert $page) => $page
            ->component('cadastros/clientes/index')
            ->where('aba', 'plano')
            ->where('verPlanos', true)
            ->has('planos', 1)
            ->where('planos.0.cliente', 'João')
            ->where('planos.0.plano', 'Plano Master')
            ->where('planos.0.mensal', true)
            ->where('planos.0.validoAte', '2026-11-04')
            ->where('planos.0.vendedor', 'Luan')
            ->where('planos.0.saldos', [
                ['servicoId' => $this->barba->id, 'servico' => 'Barba', 'restam' => 4, 'total' => 4],
                ['servicoId' => $this->cabelo->id, 'servico' => 'Cabelo', 'restam' => 3, 'total' => 4],
            ])
            ->has('opcoesDoPlano.clientes', 2)
            ->has('opcoesDoPlano.vendedores'));

    $this->actingAs(usuarioDaEquipe())->get(route('clientes.index'))
        ->assertInertia(fn (Assert $page) => $page->where('aba', 'todos')->where('planos', null));
});

it('o combo aparece na aba com o saldo único', function () {
    $combo = Plano::query()->where('nome', 'Combo Master · Cabelo')->firstOrFail();
    $combo->servicos()->attach($this->cabelo->id);
    Assinatura::factory()->create(['plano_id' => $combo->id, 'cliente_id' => $this->joao->id, 'fim' => null]);

    $planos = app(PlanosAtivosQuery::class)->handle();

    expect($planos)->toHaveCount(1)
        ->and($planos[0]->mensal)->toBeFalse()
        ->and($planos[0]->validoAte)->toBeNull()
        ->and($planos[0]->saldos[0]->servico)->toBe('Cabelo')
        ->and($planos[0]->saldos[0]->restam)->toBe(4);
});

it('altera o cliente, o vendedor e a observação do plano', function () {
    $plano = planoDoJoao();
    $pedro = Cliente::factory()->create(['nome' => 'Pedro']);
    $eduardo = Profissional::factory()->create(['nome' => 'Eduardo']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->put(route('clientes.planos.update', $plano), [
        'cliente_id' => $pedro->id, 'vendedor_id' => $eduardo->id, 'observacao' => 'Lançado no nome errado',
    ])->assertRedirect(route('clientes.index', ['aba' => 'plano']))->assertInertiaFlash('toast.message', 'Plano de Pedro alterado.');

    $plano->refresh();
    expect($plano->cliente_id)->toBe($pedro->id)
        ->and($plano->vendedor_id)->toBe($eduardo->id)
        ->and($plano->observacao)->toBe('Lançado no nome errado')
        ->and($plano->valor_pago)->toBe('200.00')
        ->and($plano->fim?->toDateString())->toBe('2026-11-04');

    $this->actingAs(usuarioDaEquipe())->put(route('clientes.planos.update', $plano), ['cliente_id' => ''])
        ->assertSessionHasErrors(['cliente_id' => 'Escolha o cliente do plano.']);
});

it('barbeiro não vê nem mexe nos planos dos clientes', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $plano = planoDoJoao();

    $this->actingAs($barbeiro)->get(route('clientes.index', ['aba' => 'plano']))
        ->assertInertia(fn (Assert $page) => $page->where('verPlanos', false)->where('aba', 'todos')->where('planos', null));
    $this->actingAs($barbeiro)->put(route('clientes.planos.update', $plano), ['cliente_id' => $this->joao->id])->assertForbidden();
});

it('o plano mensal está à venda no caixa com o que cobre', function () {
    $this->actingAs(usuarioDaEquipe())->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('combos', fn ($combos) => collect($combos)->firstWhere('nome', 'Plano Master')['servico'] === '4× Barba + 4× Cabelo'
                && collect($combos)->firstWhere('nome', 'Plano Master')['precoCentavos'] === 20000));
});

it('o cliente com plano vem marcado nas opções do caixa, com o valor de cada uso', function () {
    planoDoJoao();

    $this->actingAs(usuarioDaEquipe())->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('opcoesDeAtendimento.clientes', fn ($clientes) => ($combo = collect($clientes)->firstWhere('nome', 'João')['combo']) !== null
                && $combo['mensal'] === true && $combo['valorPorUsoCentavos'] === 2500 && $combo['restam'] === 8));
});

it('o corte do plano entra no atendimento com o preço do plano dividido pelos usos', function () {
    $plano = planoDoJoao();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano, [
        'servicos' => [$this->cabelo->id, $this->barba->id, $this->sobrancelha->id], 'valor' => '10,00', 'forma_pagamento' => 'pix',
    ]))->assertSessionHasNoErrors();

    $atendimento = Atendimento::query()->sole();
    expect($atendimento->servicos()->pluck('atendimento_servicos.preco', 'servicos.nome')->all())
        ->toEqual(['Cabelo' => '25.00', 'Barba' => '25.00', 'Sobrancelha' => '10.00'])
        ->and($atendimento->valor)->toBe('10.00')
        ->and($atendimento->valor_plano)->toBe('50.00')
        ->and($plano->usos()->pluck('servico_id')->sort()->values()->all())->toEqual(collect([$this->cabelo->id, $this->barba->id])->sort()->values()->all())
        ->and($plano->refresh()->sobrancelha_atendimento_id)->toBeNull();
});

it('o corte do plano conta no faturado e na comissão do barbeiro, mas não nas entradas do caixa', function () {
    $plano = planoDoJoao();

    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano))->assertSessionHasNoErrors();

    $atendimento = Atendimento::query()->sole();
    expect($atendimento->forma_pagamento)->toBeNull()
        ->and($atendimento->valor)->toBe('0.00')
        ->and($atendimento->valor_plano)->toBe('25.00');

    $this->actingAs(usuarioDaEquipe())->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.totalCentavos', 0)
            ->where('caixa.planoCentavos', 2500));
});

it('serviço sem saldo no plano mensal é cobrado e não tem sobrancelha grátis', function () {
    $plano = planoDoJoao();
    $plano->usos()->createMany(array_fill(0, 4, ['data' => '2026-10-05', 'servico_id' => $this->barba->id]));

    expect(app(CombosDosClientesQuery::class)->handle([$this->joao->id])[$this->joao->id]->servicoIds)->toBe([$this->cabelo->id]);

    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano, [
        'servicos' => [$this->cabelo->id, $this->barba->id], 'valor' => '25', 'forma_pagamento' => 'dinheiro',
    ]))->assertSessionHasNoErrors();

    expect(Atendimento::query()->sole()->servicos()->pluck('atendimento_servicos.preco', 'servicos.nome')->all())
        ->toEqual(['Cabelo' => '25.00', 'Barba' => '25.00']);

    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano, ['servicos' => [$this->barba->id]]))
        ->assertSessionHasErrors(['servicos' => 'O Plano Master não tem mais saldo de Barba.']);
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano, ['servicos' => [$this->sobrancelha->id]]))
        ->assertSessionHasErrors(['servicos' => 'O Plano Master cobre só Barba e Cabelo.']);
});

it('o uso vale o que o cliente pagou, mesmo depois de mudar o preço do plano', function () {
    $plano = planoDoJoao();
    $this->master->update(['preco' => '240.00']);

    expect(app(CombosDosClientesQuery::class)->handle([$this->joao->id])[$this->joao->id]->valorPorUsoCentavos)->toBe(2500);

    $this->actingAs(usuarioDaEquipe())->post(route('caixa.atendimentos.store', $this->caixa), atendimentoDoPlano($plano))->assertSessionHasNoErrors();

    expect(Atendimento::query()->sole()->valor_plano)->toBe('25.00');
});

it('o corte de combo lançado antes dos planos mensais passa a valer a parte dele no plano', function () {
    $combo = Plano::query()->where('nome', 'Combo Master · Cabelo')->firstOrFail();
    $assinatura = Assinatura::factory()->create(['plano_id' => $combo->id, 'cliente_id' => $this->joao->id, 'valor_pago' => '100.00']);
    $antigo = Atendimento::factory()->create(['cliente_id' => $this->joao->id, 'valor' => '0.00', 'forma_pagamento' => null]);
    $antigo->servicos()->attach([$this->cabelo->id => ['preco' => '0.00'], $this->sobrancelha->id => ['preco' => '0.00']]);
    $assinatura->usos()->create(['data' => '2026-10-02', 'atendimento_id' => $antigo->id]);
    $combo->servicos()->syncWithoutDetaching([$this->cabelo->id]);

    $migration = require database_path('migrations/2026_10_08_120000_preencher_valor_plano_dos_cortes_de_combo_antigos.php');
    $migration->up();
    $migration->up();

    expect($antigo->refresh()->valor_plano)->toBe('25.00')
        ->and($antigo->servicos()->pluck('atendimento_servicos.preco', 'servicos.nome')->all())
        ->toEqual(['Cabelo' => '25.00', 'Sobrancelha' => '0.00']);
});
