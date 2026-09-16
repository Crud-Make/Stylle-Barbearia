<?php

declare(strict_types=1);

use App\Models\Produto;
use App\Queries\Expositor\BebidasDoExpositorQuery;

covers(BebidasDoExpositorQuery::class);

it('lista só as bebidas ativas do expositor, por nome, com preço em centavos e estoque', function () {
    Produto::factory()->expositor()->create(['nome' => 'Soda', 'preco' => '5.00', 'estoque' => 0]);
    Produto::factory()->expositor()->create(['nome' => 'Heineken', 'preco' => '10.00', 'estoque' => 10]);
    Produto::factory()->expositor()->create(['nome' => 'Refrigerante', 'ativo' => false]);
    Produto::factory()->create(['nome' => 'Pomada']);

    $bebidas = app(BebidasDoExpositorQuery::class)->handle();

    expect(array_map(fn ($bebida): array => $bebida->toArray(), $bebidas))->toMatchArray([
        ['id' => $bebidas[0]->id, 'nome' => 'Heineken', 'precoCentavos' => 1000, 'estoque' => 10, 'estoqueMinimo' => 3],
        ['id' => $bebidas[1]->id, 'nome' => 'Soda', 'precoCentavos' => 500, 'estoque' => 0, 'estoqueMinimo' => 3],
    ]);
});
