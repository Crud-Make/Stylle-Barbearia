<?php

declare(strict_types=1);

use App\Models\Produto;
use App\Queries\Expositor\EstoqueBaixoDoExpositorQuery;

covers(EstoqueBaixoDoExpositorQuery::class);

it('traz as bebidas ativas no mínimo ou abaixo, por nome', function () {
    Produto::factory()->expositor()->create(['nome' => 'Uva', 'estoque' => 1, 'estoque_minimo' => 3]);
    Produto::factory()->expositor()->create(['nome' => 'Fanta', 'estoque' => 3, 'estoque_minimo' => 3]);
    Produto::factory()->expositor()->create(['nome' => 'Heineken', 'estoque' => 10]);
    Produto::factory()->expositor()->create(['nome' => 'Refrigerante', 'estoque' => 0, 'ativo' => false]);

    $baixo = app(EstoqueBaixoDoExpositorQuery::class)->handle();

    expect(array_map(fn ($bebida): array => $bebida->toArray(), $baixo))->toBe([
        ['nome' => 'Fanta', 'estoque' => 3, 'estoqueMinimo' => 3],
        ['nome' => 'Uva', 'estoque' => 1, 'estoqueMinimo' => 3],
    ]);
});
