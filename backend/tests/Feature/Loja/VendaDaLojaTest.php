<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\TipoProduto;
use App\Http\Controllers\Caixa\CaixaController;
use App\Http\Controllers\Loja\VendaDaLojaController;
use App\Http\Requests\Loja\VenderDaLojaRequest;
use App\Models\Caixa;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Venda;
use App\Queries\Loja\OpcoesDaLojaQuery;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;

covers(VendaDaLojaController::class, VenderDaLojaRequest::class, OpcoesDaLojaQuery::class, CaixaController::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-18 16:00:00', 'America/Sao_Paulo'));
    $this->caixa = Caixa::factory()->create(['data' => '2026-09-18']);
    $this->eduardo = Profissional::factory()->create(['nome' => 'Eduardo', 'papel' => Papel::Barbeiro]);
    $this->minoxidil = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Minoxidil', 'preco' => '80.00', 'comissao_percentual' => '33.33']);
    $this->pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Pomada', 'preco' => '25.00']);
});

/**
 * @return array<string, mixed>
 */
function carrinhoDaTela(array $campos = []): array
{
    return [
        'carrinho_id' => (string) Str::uuid(),
        'vendedor_id' => test()->eduardo->id,
        'forma_pagamento' => 'pix',
        'itens' => [
            ['produto_id' => test()->minoxidil->id, 'quantidade' => '1', 'comissao_percentual' => '33,33'],
            ['produto_id' => test()->pomada->id, 'quantidade' => '2', 'comissao_percentual' => ''],
        ],
        'cliente_id' => '',
        'cliente_novo' => '',
        ...$campos,
    ];
}

it('oferece os produtos ativos e a equipe no caixa aberto', function () {
    Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'ativo' => false]);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('loja.produtos', 2)
            ->where('loja.produtos.0.nome', 'Minoxidil')
            ->where('loja.vendedores', fn ($v) => collect($v)->pluck('nome')->contains('Eduardo')));
});

it('vende o carrinho, entra no caixa e a comissão sai do lucro', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)->post(route('caixa.vendas-loja.store', $this->caixa), carrinhoDaTela(['cliente_novo' => 'Rikelme']))
        ->assertRedirect(route('caixa.index'))
        ->assertInertiaFlash('toast.message', 'Venda registrada: R$ 130,00.');

    expect(Venda::query()->sum('comissao_valor'))->toEqual('26.66')
        ->and(Venda::query()->where('cliente_id', Cliente::query()->where('nome', 'Rikelme')->value('id'))->count())->toBe(2);

    $this->actingAs($dono)->get(route('caixa.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('caixa.totalCentavos', 13000)
            ->where('caixa.comissoesCentavos', 2666));
});

it('valida o carrinho', function () {
    $this->actingAs(usuarioDaEquipe())
        ->post(route('caixa.vendas-loja.store', $this->caixa), carrinhoDaTela(['itens' => [], 'vendedor_id' => '']))
        ->assertSessionHasErrors(['itens' => 'Coloque pelo menos um produto no carrinho.', 'vendedor_id' => 'Escolha quem vendeu.']);

    $this->actingAs(usuarioDaEquipe())
        ->post(route('caixa.vendas-loja.store', $this->caixa), carrinhoDaTela(['itens' => [
            ['produto_id' => Produto::factory()->expositor()->create()->id, 'quantidade' => '0', 'comissao_percentual' => '120'],
        ]]))
        ->assertSessionHasErrors(['itens.0.produto_id', 'itens.0.quantidade', 'itens.0.comissao_percentual' => 'A comissão vai de 0 a 100%.']);

    expect(Venda::query()->count())->toBe(0);
});

it('não vende com o caixa fechado nem por barbeiro', function () {
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->post(route('caixa.vendas-loja.store', $this->caixa), carrinhoDaTela())->assertForbidden();

    $this->caixa->update(['fechado_em' => now(), 'fechado_por' => usuarioDaEquipe()->id, 'valor_contado' => '0.00']);
    $this->actingAs(usuarioDaEquipe())->post(route('caixa.vendas-loja.store', $this->caixa), carrinhoDaTela())->assertForbidden();

    expect(Venda::query()->count())->toBe(0);
});
