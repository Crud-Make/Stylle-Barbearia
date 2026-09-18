<?php

declare(strict_types=1);

use App\Enums\Papel;
use App\Enums\TipoProduto;
use App\Http\Controllers\Loja\LojaController;
use App\Http\Requests\Loja\SalvarProdutoRequest;
use App\Models\Produto;
use App\Models\Venda;
use App\Policies\ProdutoPolicy;
use App\Queries\Loja\LojaQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(LojaController::class, SalvarProdutoRequest::class, ProdutoPolicy::class, LojaQuery::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-18 16:00:00', 'America/Sao_Paulo')));

it('lista os produtos da loja com o que vendeu no mês, sem as bebidas', function () {
    $minoxidil = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Minoxidil', 'preco' => '80.00', 'comissao_percentual' => '33.33']);
    Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Kit', 'preco' => '110.00', 'comissao_percentual' => null]);
    Produto::factory()->expositor()->create(['nome' => 'Heineken']);
    Venda::factory()->create(['produto_id' => $minoxidil->id, 'data' => '2026-09-02', 'quantidade' => 2, 'valor_total' => '160.00']);
    Venda::factory()->create(['produto_id' => $minoxidil->id, 'data' => '2026-08-30', 'quantidade' => 1, 'valor_total' => '80.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->get(route('loja.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('loja/index')
            ->where('podeGerenciar', false)
            ->has('produtos', 2)
            ->where('produtos.0.nome', 'Kit')
            ->where('produtos.0.vendidosNoMes', 0)
            ->where('produtos.1.nome', 'Minoxidil')
            ->where('produtos.1.precoCentavos', 8000)
            ->where('produtos.1.comissaoPercentual', '33.33')
            ->where('produtos.1.vendidosNoMes', 2)
            ->where('produtos.1.vendidoNoMesCentavos', 16000));
});

it('o dono cadastra e altera produto da loja', function () {
    $dono = usuarioDaEquipe();

    $this->actingAs($dono)->get(route('loja.create'))->assertOk();
    $this->actingAs($dono)
        ->post(route('loja.store'), ['nome' => 'Pomada grande', 'preco' => '25,00', 'comissao_percentual' => '20', 'ativo' => '1'])
        ->assertRedirect(route('loja.index'))
        ->assertInertiaFlash('toast.message', 'Produto cadastrado.');

    $pomada = Produto::query()->where('nome', 'Pomada grande')->firstOrFail();
    expect($pomada->tipo)->toBe(TipoProduto::Revenda)->and($pomada->comissao_percentual)->toBe('20.00');

    $this->actingAs($dono)->get(route('loja.edit', $pomada))
        ->assertInertia(fn (Assert $page) => $page->component('loja/form')->where('produto.precoCentavos', 2500));
    $this->actingAs($dono)
        ->put(route('loja.update', $pomada), ['nome' => 'Pomada grande', 'preco' => '27,50', 'comissao_percentual' => '', 'ativo' => '1'])
        ->assertInertiaFlash('toast.message', 'Produto atualizado.');

    expect($pomada->refresh()->preco)->toBe('27.50')->and($pomada->comissao_percentual)->toBeNull();
});

it('valida preço e comissão', function () {
    $this->actingAs(usuarioDaEquipe())
        ->post(route('loja.store'), ['nome' => '', 'preco' => 'abc', 'comissao_percentual' => '150'])
        ->assertSessionHasErrors([
            'nome',
            'preco' => 'Informe o preço em reais, como 25,00.',
            'comissao_percentual' => 'A comissão vai de 0 a 100%.',
        ]);
});

it('só o dono mexe, e só em produto da loja', function () {
    $barbeiro = usuarioDaEquipe(Papel::Barbeiro);
    $cerveja = Produto::factory()->expositor()->create();
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda]);

    $this->actingAs($barbeiro)->get(route('loja.create'))->assertForbidden();
    $this->actingAs($barbeiro)->post(route('loja.store'), ['nome' => 'X', 'preco' => '1'])->assertForbidden();
    $this->actingAs($barbeiro)->put(route('loja.update', $pomada), ['nome' => 'X', 'preco' => '1'])->assertForbidden();
    $this->actingAs(usuarioDaEquipe())->put(route('loja.update', $cerveja), ['nome' => 'X', 'preco' => '1'])->assertForbidden();
});
