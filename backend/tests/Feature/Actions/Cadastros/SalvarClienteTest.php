<?php

declare(strict_types=1);

use App\Actions\Cadastros\SalvarCliente;
use App\Data\SalvarClienteData;
use App\Models\Cliente;

covers(SalvarCliente::class);

it('creates a client with phone and note', function () {
    $cliente = app(SalvarCliente::class)->handle(new SalvarClienteData(
        nome: 'Rikelme',
        telefone: '+5561999998888',
        observacao: 'Prefere tesoura',
    ));

    expect($cliente->refresh())
        ->nome->toBe('Rikelme')
        ->telefone->toBe('+5561999998888')
        ->observacao->toBe('Prefere tesoura');
});

it('updates a client and clears the optional fields', function () {
    $cliente = Cliente::factory()->create(['observacao' => 'kids']);

    app(SalvarCliente::class)->handle(new SalvarClienteData(nome: 'Daniel', telefone: null, observacao: null), $cliente);

    expect($cliente->refresh())
        ->nome->toBe('Daniel')
        ->telefone->toBeNull()
        ->observacao->toBeNull()
        ->and(Cliente::query()->count())->toBe(1);
});
