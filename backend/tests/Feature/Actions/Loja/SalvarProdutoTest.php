<?php

declare(strict_types=1);

use App\Actions\Loja\SalvarProduto;
use App\Data\Loja\SalvarProdutoData;
use App\Enums\TipoProduto;
use App\Models\Produto;

covers(SalvarProduto::class, SalvarProdutoData::class);

it('cadastra produto da loja como revenda, sem estoque', function () {
    $produto = app(SalvarProduto::class)->handle(new SalvarProdutoData('Pomada grande', '25.00', '20.00', true));

    expect($produto->refresh()->tipo)->toBe(TipoProduto::Revenda)
        ->and($produto->preco)->toBe('25.00')
        ->and($produto->comissao_percentual)->toBe('20.00')
        ->and($produto->estoque)->toBeNull();
});

it('altera preço, tira a comissão e desativa', function () {
    $produto = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'comissao_percentual' => '20.00']);

    app(SalvarProduto::class)->handle(new SalvarProdutoData('Pomada', '30.00', null, false), $produto);

    expect($produto->refresh()->preco)->toBe('30.00')
        ->and($produto->comissao_percentual)->toBeNull()
        ->and($produto->ativo)->toBeFalse();
});
