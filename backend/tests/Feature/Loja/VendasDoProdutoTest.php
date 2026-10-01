<?php

declare(strict_types=1);

use App\Enums\FormaPagamento;
use App\Enums\Papel;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Http\Controllers\Loja\LojaController;
use App\Http\Requests\Loja\VerLojaRequest;
use App\Models\Cliente;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Venda;
use App\Policies\ProdutoPolicy;
use App\Queries\Loja\VendasDoProdutoQuery;
use Carbon\CarbonImmutable;
use Inertia\Testing\AssertableInertia as Assert;

covers(LojaController::class, VerLojaRequest::class, ProdutoPolicy::class, VendasDoProdutoQuery::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-10-01 20:00:00', 'America/Sao_Paulo'));
    $this->pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Pomada grande', 'preco' => '25.00', 'comissao_percentual' => '20.00', 'estoque' => null]);
});

it('mostra ao dono cada venda do produto no mês, com vendedor, forma, comissão e cliente', function () {
    $alessandra = Profissional::factory()->create(['nome' => 'Alessandra']);
    $cliente = Cliente::factory()->create(['nome' => 'kaio']);
    $venda = Venda::factory()->create([
        'produto_id' => $this->pomada->id, 'vendedor_id' => $alessandra->id, 'cliente_id' => $cliente->id,
        'data' => '2026-10-01', 'quantidade' => 2, 'valor_total' => '50.00', 'comissao_valor' => '10.00',
        'forma_pagamento' => FormaPagamento::Pix,
    ]);
    $venda->forceFill(['criado_em' => CarbonImmutable::parse('2026-10-01 19:42:00', 'America/Sao_Paulo')->utc()])->save();
    Venda::factory()->create(['produto_id' => $this->pomada->id, 'data' => '2026-09-30']);
    Venda::factory()->create(['data' => '2026-10-01']);

    $this->actingAs(usuarioDaEquipe())->get(route('loja.index', ['produto' => $this->pomada->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->missing('vendasDoProduto')
            ->reloadOnly('vendasDoProduto', fn (Assert $recarga) => $recarga
                ->where('vendasDoProduto.nome', 'Pomada grande')
                ->where('vendasDoProduto.mes', '2026-10')
                ->where('vendasDoProduto.vendidos', 2)
                ->where('vendasDoProduto.totalCentavos', 5000)
                ->where('vendasDoProduto.comissaoCentavos', 1000)
                ->where('vendasDoProduto.estoque', null)
                ->has('vendasDoProduto.vendas', 1)
                ->where('vendasDoProduto.vendas.0.dia', '2026-10-01')
                ->where('vendasDoProduto.vendas.0.hora', '19:42')
                ->where('vendasDoProduto.vendas.0.quantidade', 2)
                ->where('vendasDoProduto.vendas.0.valorCentavos', 5000)
                ->where('vendasDoProduto.vendas.0.formaPagamento', 'pix')
                ->where('vendasDoProduto.vendas.0.vendedor', 'Alessandra')
                ->where('vendasDoProduto.vendas.0.comissaoCentavos', 1000)
                ->where('vendasDoProduto.vendas.0.cliente', 'kaio')
                ->has('vendasDoProduto.movimentos', 0)));
});

it('anda pelos meses e lista as entradas e saídas de estoque do produto, sem repetir as vendas', function () {
    $this->pomada->update(['estoque' => 8]);
    MovimentoLoja::factory()->create(['produto_id' => $this->pomada->id, 'tipo' => TipoMovimentoLoja::Entrada, 'quantidade' => 10, 'criado_em' => '2026-09-05 13:00:00']);
    MovimentoLoja::factory()->create(['produto_id' => $this->pomada->id, 'tipo' => TipoMovimentoLoja::Saida, 'quantidade' => 1, 'motivo' => 'Uso no salão', 'criado_em' => '2026-09-10 13:00:00']);
    MovimentoLoja::factory()->create(['produto_id' => $this->pomada->id, 'tipo' => TipoMovimentoLoja::Venda, 'quantidade' => 1, 'criado_em' => '2026-09-12 13:00:00']);
    MovimentoLoja::factory()->create(['produto_id' => $this->pomada->id, 'tipo' => TipoMovimentoLoja::Entrada, 'quantidade' => 3, 'criado_em' => '2026-10-01 13:00:00']);
    Venda::factory()->create(['produto_id' => $this->pomada->id, 'data' => '2026-09-12', 'valor_total' => '25.00', 'comissao_valor' => '5.00', 'vendedor_id' => null, 'forma_pagamento' => FormaPagamento::Dinheiro]);

    $this->actingAs(usuarioDaEquipe())->get(route('loja.index', ['produto' => $this->pomada->id, 'mes' => '2026-09']))
        ->assertInertia(fn (Assert $page) => $page
            ->reloadOnly('vendasDoProduto', fn (Assert $recarga) => $recarga
                ->where('vendasDoProduto.mes', '2026-09')
                ->where('vendasDoProduto.estoque', 8)
                ->where('vendasDoProduto.vendidos', 1)
                ->where('vendasDoProduto.vendas.0.vendedor', null)
                ->where('vendasDoProduto.vendas.0.cliente', null)
                ->has('vendasDoProduto.movimentos', 2)
                ->where('vendasDoProduto.movimentos.0.tipo', 'saida')
                ->where('vendasDoProduto.movimentos.0.motivo', 'Uso no salão')
                ->where('vendasDoProduto.movimentos.1.tipo', 'entrada')));
});

it('mês futuro vira o mês de hoje', function () {
    $this->actingAs(usuarioDaEquipe())->get(route('loja.index', ['produto' => $this->pomada->id, 'mes' => '2027-01']))
        ->assertInertia(fn (Assert $page) => $page
            ->reloadOnly('vendasDoProduto', fn (Assert $recarga) => $recarga->where('vendasDoProduto.mes', '2026-10')));
});

it('barbeiro e atendente não veem as vendas do produto', function (Papel $papel) {
    Venda::factory()->create(['produto_id' => $this->pomada->id, 'data' => '2026-10-01']);

    $this->actingAs(usuarioDaEquipe($papel))->get(route('loja.index', ['produto' => $this->pomada->id]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->reloadOnly('vendasDoProduto', fn (Assert $recarga) => $recarga->where('vendasDoProduto', null)));
})->with([Papel::Barbeiro, Papel::Atendente]);

it('sem produto pedido, não há vendas para mostrar', function () {
    $this->actingAs(usuarioDaEquipe())->get(route('loja.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->reloadOnly('vendasDoProduto', fn (Assert $recarga) => $recarga->where('vendasDoProduto', null)));
});

it('recusa produto que não é da loja e mês inválido', function () {
    $cerveja = Produto::factory()->expositor()->create();

    $this->actingAs(usuarioDaEquipe())->get(route('loja.index', ['produto' => $cerveja->id, 'mes' => 'outubro']))
        ->assertSessionHasErrors([
            'produto' => 'Esse produto não é da loja.',
            'mes' => 'Escolha o mês.',
        ]);
});
