<?php

declare(strict_types=1);

use App\Actions\Expositor\AlterarPrecoDaBebida;
use App\Data\Expositor\AlterarPrecoDaBebidaData;
use App\Models\Produto;

covers(AlterarPrecoDaBebida::class, AlterarPrecoDaBebidaData::class);

it('grava o novo preço e devolve a bebida já atualizada', function () {
    $guarana = Produto::factory()->expositor()->create(['preco' => '5.00']);

    $alterado = app(AlterarPrecoDaBebida::class)->handle($guarana, new AlterarPrecoDaBebidaData(preco: '6.50'));

    expect($alterado->preco)->toBe('6.50')
        ->and($guarana->refresh()->preco)->toBe('6.50');
});

it('não mexe no estoque nem nas outras bebidas', function () {
    $guarana = Produto::factory()->expositor()->create(['preco' => '5.00', 'estoque' => 7]);
    $fanta = Produto::factory()->expositor()->create(['preco' => '5.00']);

    app(AlterarPrecoDaBebida::class)->handle($guarana, new AlterarPrecoDaBebidaData(preco: '6.00'));

    expect($guarana->refresh()->estoque)->toBe(7)
        ->and($fanta->refresh()->preco)->toBe('5.00');
});
