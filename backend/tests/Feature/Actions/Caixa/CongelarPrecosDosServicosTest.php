<?php

declare(strict_types=1);

use App\Actions\Caixa\CongelarPrecosDosServicos;
use App\Models\Servico;

covers(CongelarPrecosDosServicos::class);

it('divide o valor cobrado na proporção da tabela, com os centavos no último serviço', function () {
    $corte = Servico::factory()->create(['preco' => '30.00']);
    $barba = Servico::factory()->create(['preco' => '15.00']);

    expect(app(CongelarPrecosDosServicos::class)->handle([$corte->id, $barba->id], 4000))->toBe([
        $corte->id => ['preco' => '26.66'],
        $barba->id => ['preco' => '13.34'],
    ]);
});

it('põe tudo no último quando a tabela soma zero', function () {
    $brinde = Servico::factory()->create(['preco' => '0.00']);
    $outro = Servico::factory()->create(['preco' => '0.00']);

    expect(app(CongelarPrecosDosServicos::class)->handle([$brinde->id, $outro->id], 1000))->toBe([
        $brinde->id => ['preco' => '0.00'],
        $outro->id => ['preco' => '10.00'],
    ]);
});
