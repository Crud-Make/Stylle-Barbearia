<?php

declare(strict_types=1);

use App\Actions\Loja\VenderDaLoja;
use App\Data\Loja\ItemDoCarrinhoData;
use App\Data\Loja\VenderDaLojaData;
use App\Enums\FormaPagamento;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\Profissional;
use App\Models\Venda;
use Carbon\CarbonImmutable;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

covers(VenderDaLoja::class, VenderDaLojaData::class, ItemDoCarrinhoData::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-18 16:00:00', 'America/Sao_Paulo')));

function carrinho(array $itens, ?string $chave = null): VenderDaLojaData
{
    return new VenderDaLojaData(
        carrinhoId: $chave ?? (string) Str::uuid(),
        vendedorId: Profissional::factory()->create()->id,
        formaPagamento: FormaPagamento::Pix,
        itens: $itens,
        clienteId: null,
        clienteNovo: null,
    );
}

it('vende cada produto do carrinho com o preço do cadastro e a comissão combinada', function () {
    $minoxidil = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '80.00']);
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '25.00']);

    $vendas = app(VenderDaLoja::class)->handle(carrinho([
        new ItemDoCarrinhoData($minoxidil->id, 1, '33.33'),
        new ItemDoCarrinhoData($pomada->id, 2, '0'),
    ]));

    expect($vendas)->toHaveCount(2)
        ->and($vendas[0]->valor_total)->toBe('80.00')
        ->and($vendas[0]->comissao_valor)->toBe('26.66')
        ->and($vendas[1]->valor_total)->toBe('50.00')
        ->and($vendas[1]->comissao_valor)->toBe('0.00')
        ->and($vendas[1]->data->toDateString())->toBe('2026-09-18')
        ->and($vendas[1]->carrinho_id)->toBe($vendas[0]->carrinho_id);
});

it('não vende o mesmo carrinho duas vezes', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '25.00']);
    $dados = carrinho([new ItemDoCarrinhoData($pomada->id, 1, '20')]);

    app(VenderDaLoja::class)->handle($dados);
    $segunda = app(VenderDaLoja::class)->handle($dados);

    expect($segunda)->toHaveCount(1)->and(Venda::query()->count())->toBe(1);
});

it('quando a unique do carrinho dispara, devolve o que ficou gravado com a chave em vez de estourar', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '25.00']);
    Venda::creating(fn () => throw new UniqueConstraintViolationException('pgsql', 'insert into vendas', [], new PDOException('duplicado')));

    $vendas = app(VenderDaLoja::class)->handle(carrinho([new ItemDoCarrinhoData($pomada->id, 1, '0')]));

    expect($vendas)->toBeEmpty()->and(Venda::query()->count())->toBe(0);
});

it('baixa o estoque contado e registra o movimento da venda; sem contagem, vende sem baixar', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '25.00', 'estoque' => 5]);
    $kit = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'preco' => '110.00', 'estoque' => null]);

    app(VenderDaLoja::class)->handle(carrinho([
        new ItemDoCarrinhoData($pomada->id, 2, '0'),
        new ItemDoCarrinhoData($kit->id, 1, '0'),
    ]));

    expect($pomada->refresh()->estoque)->toBe(3)
        ->and($kit->refresh()->estoque)->toBeNull()
        ->and(MovimentoLoja::query()->where('tipo', TipoMovimentoLoja::Venda)->sole()->quantidade)->toBe(2);
});

it('recusa o carrinho inteiro quando falta unidade de um produto', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Pomada', 'estoque' => 1]);
    $oleo = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'estoque' => 5]);

    expect(fn () => app(VenderDaLoja::class)->handle(carrinho([
        new ItemDoCarrinhoData($oleo->id, 1, '0'),
        new ItemDoCarrinhoData($pomada->id, 2, '0'),
    ])))->toThrow(ValidationException::class, 'Só há 1 de Pomada no estoque.');

    expect(Venda::query()->count())->toBe(0)->and($oleo->refresh()->estoque)->toBe(5);
});
