<?php

declare(strict_types=1);

use App\Enums\TipoProduto;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use Database\Seeders\ExpositorSeeder;
use Database\Seeders\PlanilhaSeeder;

covers(ExpositorSeeder::class);

it('carrega o expositor informado sobre a planilha e rodar de novo não duplica nada', function () {
    $this->seed(PlanilhaSeeder::class);
    $aguaSemGas = Produto::query()->where('nome', 'Água sem gás')->sole();

    $this->seed(ExpositorSeeder::class);
    $this->seed(ExpositorSeeder::class);

    $bebidas = Produto::query()->doExpositor()->get();

    expect($bebidas->mapWithKeys(fn (Produto $p): array => [$p->nome => [$p->estoque, $p->preco]])->all())->toEqual([
        'Água com gás' => [10, '3.00'],
        'Água mineral' => [10, '3.00'],
        'Fanta' => [10, '5.00'],
        'Guaraná' => [10, '5.00'],
        'Heineken' => [10, '10.00'],
        'Soda' => [10, '5.00'],
        'Uva' => [1, '5.00'],
    ])
        ->and($bebidas->every(fn (Produto $p): bool => $p->tipo === TipoProduto::Expositor && $p->comissao_percentual === null))->toBeTrue()
        ->and(Produto::query()->find($aguaSemGas->id)?->nome)->toBe('Água mineral')
        ->and(Produto::query()->where('nome', 'Refrigerante')->sole()->ativo)->toBeFalse()
        ->and(MovimentoExpositor::query()->count())->toBe(7)
        ->and(MovimentoExpositor::query()->sum('quantidade'))->toBe(61);
});
