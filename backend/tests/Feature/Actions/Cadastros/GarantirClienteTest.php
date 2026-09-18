<?php

declare(strict_types=1);

use App\Actions\Cadastros\GarantirCliente;
use App\Models\Cliente;

covers(GarantirCliente::class);

it('usa o cliente escolhido na busca', function () {
    $ana = Cliente::factory()->create();

    expect(app(GarantirCliente::class)->handle($ana->id, 'Outro nome'))->toBe($ana->id)
        ->and(Cliente::query()->count())->toBe(1);
});

it('cadastra o nome digitado de quem ainda não tem cadastro', function () {
    $id = app(GarantirCliente::class)->handle(null, '  João   Pedro ');

    expect(Cliente::query()->findOrFail($id)->nome)->toBe('João Pedro');
});

it('reaproveita o cadastro com o mesmo nome, sem diferença de maiúsculas', function () {
    $joao = Cliente::factory()->create(['nome' => 'João Pedro']);

    expect(app(GarantirCliente::class)->handle(null, 'joão pedro'))->toBe($joao->id)
        ->and(Cliente::query()->count())->toBe(1);
});

it('deixa sem cadastro quando não há escolha nem nome', function () {
    expect(app(GarantirCliente::class)->handle(null, '   '))->toBeNull()
        ->and(app(GarantirCliente::class)->handle(null, null))->toBeNull();
});
