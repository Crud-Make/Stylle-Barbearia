<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Http\Controllers\Planos\PlanoController;
use App\Http\Controllers\Planos\VindaDoPlanoController;
use App\Http\Requests\Planos\UsarPlanoRequest;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Plano;
use App\Models\Profissional;
use App\Models\Servico;
use App\Queries\Planos\ClientesDoPlanoQuery;
use App\Queries\Planos\OpcoesDoPlanoQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(PlanoController::class, VindaDoPlanoController::class, UsarPlanoRequest::class, ClientesDoPlanoQuery::class, OpcoesDoPlanoQuery::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-08 10:00:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-10-08']);
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->cabelo = Servico::factory()->create(['nome' => 'Cabelo', 'preco' => '30.00']);
    $this->barba = Servico::factory()->create(['nome' => 'Barba', 'preco' => '25.00']);
    $this->master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();
    $this->master->servicos()->attach([$this->cabelo->id => ['quantidade' => 4], $this->barba->id => ['quantidade' => 4]]);
    $this->joao = Cliente::factory()->create(['nome' => 'João']);
    $this->plano = Assinatura::factory()->create([
        'plano_id' => $this->master->id, 'cliente_id' => $this->joao->id, 'vendedor_id' => $this->eduardo->id,
        'inicio' => '2026-10-05', 'fim' => '2026-11-04', 'valor_pago' => '200.00',
    ]);
});

/**
 * @param  list<string>  $servicos
 * @return array<string, mixed>
 */
function vindaDoJoao(array $servicos, array $campos = []): array
{
    return [
        'chave_idempotencia' => (string) Str::uuid(), 'profissional_id' => test()->eduardo->id, 'cliente_id' => test()->joao->id,
        'servicos' => $servicos, 'valor' => '0', 'assinatura_id' => test()->plano->id, ...$campos,
    ];
}

it('mostra cada cliente do plano com os quadradinhos de cada serviço e os dias que faltam', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->cabelo->id, $this->barba->id]));
    // Vencido e combo já usado por inteiro saem da aba.
    Assinatura::factory()->create(['plano_id' => $this->master->id, 'inicio' => '2026-08-01', 'fim' => '2026-08-31']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('planos.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('planos/index')
            ->where('caixaId', $this->caixa->id)
            ->has('planos', 1)
            ->where('planos.0.cliente', 'João')
            ->where('planos.0.diasRestantes', 27)
            ->where('planos.0.linhas', [
                ['servico' => 'Cabelo', 'total' => 4, 'usos' => [['data' => '2026-10-08', 'barbeiro' => 'Eduardo']]],
                ['servico' => 'Barba', 'total' => 4, 'usos' => [['data' => '2026-10-08', 'barbeiro' => 'Eduardo']]],
            ])
            ->where('planos.0.servicos.0.restam', 3)
            ->has('combos')
            ->where('opcoes.barbeiros', fn ($barbeiros) => collect($barbeiros)->contains('nome', 'Eduardo')));
});

it('o combo tem uma fileira só e sai da aba quando acaba', function () {
    $combo = Plano::query()->where('nome', 'Combo Premium · Cabelo')->firstOrFail();
    $combo->servicos()->attach($this->cabelo->id);
    $usado = Assinatura::factory()->create(['plano_id' => $combo->id, 'cliente_id' => Cliente::factory()->create(['nome' => 'Ana'])->id, 'fim' => null]);
    $usado->usos()->create(['data' => '2026-10-01']);

    $planos = app(ClientesDoPlanoQuery::class)->handle();
    expect($planos)->toHaveCount(2)
        ->and($planos[0]->cliente)->toBe('Ana')
        ->and($planos[0]->diasRestantes)->toBeNull()
        ->and($planos[0]->linhas)->toHaveCount(1)
        ->and($planos[0]->linhas[0]->usos[0]->barbeiro)->toBeNull();

    $usado->usos()->create(['data' => '2026-10-02']);
    expect(app(ClientesDoPlanoQuery::class)->handle())->toHaveCount(1);
});

it('a vinda marcada na aba é um atendimento do caixa de hoje pago pelo plano', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))
        ->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->cabelo->id]))
        ->assertRedirect(route('planos.index'))
        ->assertInertiaFlash('toast.message', 'Vinda de João marcada no plano.');

    $atendimento = Atendimento::query()->sole();
    expect($atendimento->valor_plano)->toBe('25.00')
        ->and($atendimento->forma_pagamento)->toBeNull()
        ->and($atendimento->profissional_id)->toBe($this->eduardo->id)
        ->and($this->plano->usos()->sole()->servico_id)->toBe($this->cabelo->id);
});

it('não passa do saldo do serviço nem marca vinda sem quem atendeu', function () {
    foreach (range(1, 4) as $vez) {
        $this->actingAs(usuarioDaEquipe())->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->cabelo->id]));
    }

    $this->actingAs(usuarioDaEquipe())->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->cabelo->id]))
        ->assertSessionHasErrors(['servicos' => 'O Plano Master não tem mais saldo de Cabelo.']);
    $this->actingAs(usuarioDaEquipe())->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->barba->id]))
        ->assertSessionHasNoErrors();
    $this->actingAs(usuarioDaEquipe())->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->barba->id], ['profissional_id' => '', 'assinatura_id' => '']))
        ->assertSessionHasErrors(['profissional_id' => 'Escolha quem atendeu.', 'assinatura_id']);
});

it('registra o cliente no plano pela aba, com o dinheiro no caixa de hoje', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('planos.store', $this->caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'plano_id' => $this->master->id, 'cliente_novo' => 'Pedro',
        'vendedor_id' => $this->eduardo->id, 'forma_pagamento' => 'pix',
    ])->assertRedirect(route('planos.index'))->assertInertiaFlash('toast.message', 'Pedro entrou no plano.');

    $novo = Assinatura::query()->whereHas('cliente', fn ($q) => $q->where('nome', 'Pedro'))->sole();
    expect($novo->inicio->toDateString())->toBe('2026-10-08')
        ->and($novo->fim?->toDateString())->toBe('2026-12-07') // 60 dias
        ->and($novo->valor_pago)->toBe('200.00');
});

it('sem o caixa de hoje aberto a aba só mostra, e barbeiro não entra', function () {
    $this->caixa->update(['fechado_em' => now(), 'fechado_por' => $this->caixa->aberto_por, 'valor_contado' => '100.00']);

    $this->actingAs(usuarioDaEquipe())->get(route('planos.index'))
        ->assertInertia(fn (Assert $page) => $page->where('caixaId', null)->where('combos', [])->where('opcoes', null));
    $this->actingAs(usuarioDaEquipe())->post(route('planos.usar', $this->caixa), vindaDoJoao([$this->cabelo->id]))->assertForbidden();
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('planos.index'))->assertForbidden();
});
