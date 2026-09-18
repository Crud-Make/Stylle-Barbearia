<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\TipoProduto;
use App\Http\Controllers\Caixa\CaixaController;
use App\Http\Requests\Caixa\AbrirCaixaRequest;
use App\Http\Requests\Caixa\VerCaixaRequest;
use App\Models\Atendimento;
use App\Models\Caixa;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Servico;
use App\Models\Venda;
use App\Policies\CaixaPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(CaixaController::class, VerCaixaRequest::class, AbrirCaixaRequest::class, CaixaPolicy::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-18 10:00:00', 'America/Sao_Paulo')));

it('o dono abre o caixa de um dia passado do mês e volta para ele', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)->get(route('caixa.index', ['data' => '2026-09-15']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.data', '2026-09-15')
            ->where('caixa.caixa', null)
            ->where('ehHoje', false)
            ->where('podeEscolherDia', true)
            ->where('podeOperar', true));

    $this->actingAs($dono)->post(route('caixa.abrir'), ['valor_abertura' => '50', 'data' => '2026-09-15'])
        ->assertRedirect(route('caixa.index', ['data' => '2026-09-15']));

    expect(Caixa::query()->whereDate('data', '2026-09-15')->exists())->toBeTrue();
});

it('lança atendimento e venda com a data do caixa passado, sem hora, e não oferece bebida', function () {
    $dono = usuarioDaEquipe();
    $caixa = Caixa::factory()->create(['data' => '2026-09-15']);
    $barbeiro = Profissional::factory()->create(['papel' => Papel::Barbeiro]);
    $corte = Servico::factory()->create(['preco' => '30.00']);
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '25.00']);
    Produto::factory()->expositor()->create();

    $this->actingAs($dono)->post(route('caixa.atendimentos.store', $caixa), [
        'chave_idempotencia' => (string) Str::uuid(), 'profissional_id' => $barbeiro->id,
        'servicos' => [$corte->id], 'valor' => '30', 'forma_pagamento' => 'pix',
    ])->assertRedirect(route('caixa.index', ['data' => '2026-09-15']));
    $this->actingAs($dono)->post(route('caixa.vendas-loja.store', $caixa), [
        'carrinho_id' => (string) Str::uuid(), 'vendedor_id' => $barbeiro->id, 'forma_pagamento' => 'pix',
        'itens' => [['produto_id' => $pomada->id, 'quantidade' => '1']],
    ])->assertRedirect(route('caixa.index', ['data' => '2026-09-15']));

    $atendimento = Atendimento::query()->sole();
    expect($atendimento->data->toDateString())->toBe('2026-09-15')
        ->and($atendimento->hora)->toBeNull()
        ->and(Venda::query()->sole()->data->toDateString())->toBe('2026-09-15');

    $this->actingAs($dono)->get(route('caixa.index', ['data' => '2026-09-15']))
        ->assertInertia(fn (Assert $page) => $page->where('bebidas', null)->has('loja.produtos')->where('caixa.totalCentavos', 5500));
    $this->actingAs($dono)->post(route('caixa.vendas-expositor.store', $caixa), ['chave_idempotencia' => (string) Str::uuid(), 'produto_id' => Produto::query()->where('tipo', 'expositor')->value('id'), 'quantidade' => 1, 'forma_pagamento' => 'pix'])
        ->assertForbidden();
});

it('o dono fecha o caixa passado e continua nele', function () {
    $dono = usuarioDaEquipe();
    $caixa = Caixa::factory()->create(['data' => '2026-09-15']);

    $this->actingAs($dono)->put(route('caixa.fechar', $caixa), ['valor_contado' => '50,00'])
        ->assertRedirect(route('caixa.index', ['data' => '2026-09-15']));

    expect($caixa->refresh()->estaFechado())->toBeTrue();
});

it('atendente não escolhe outro dia nem abre caixa passado; ninguém abre mês passado ou dia futuro', function () {
    $atendente = usuarioDaEquipe(Papel::Atendente);

    $this->actingAs($atendente)->get(route('caixa.index', ['data' => '2026-09-15']))
        ->assertInertia(fn (Assert $page) => $page->where('caixa.data', '2026-09-18')->where('podeEscolherDia', false));
    $this->actingAs($atendente)->post(route('caixa.abrir'), ['valor_abertura' => '50', 'data' => '2026-09-15'])->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.abrir'), ['valor_abertura' => '50', 'data' => '2026-08-31'])->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.abrir'), ['valor_abertura' => '50', 'data' => '2026-09-19'])->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->get(route('caixa.index', ['data' => '2026-09-25']))
        ->assertInertia(fn (Assert $page) => $page->where('caixa.data', '2026-09-18'));

    expect(Caixa::query()->count())->toBe(0);
});
