<?php

declare(strict_types=1);

use App\Actions\Cadastros\GarantirCliente;
use App\Models\Cliente;

covers(GarantirCliente::class);

it('usa o cliente escolhido na busca', function () {
    $ana = Cliente::factory()->create();

    expect(app(GarantirCliente::class)->handle($ana->id, 'Outro nome', '+5561998123344'))->toBe($ana->id)
        ->and(Cliente::query()->count())->toBe(1);
});

it('cadastra o nome digitado de quem ainda não tem cadastro', function () {
    $id = app(GarantirCliente::class)->handle(null, '  João   Pedro ');

    expect(Cliente::query()->findOrFail($id))->nome->toBe('João Pedro')->telefone->toBeNull();
});

it('cadastra outro cliente com o mesmo nome, porque nome igual não é a mesma pessoa', function () {
    $joao = Cliente::factory()->create(['nome' => 'João Pedro', 'telefone' => '+5561999998888']);

    $id = app(GarantirCliente::class)->handle(null, 'joão pedro', '+5561988887777');

    expect($id)->not->toBe($joao->id)
        ->and(Cliente::query()->findOrFail($id))->nome->toBe('joão pedro')->telefone->toBe('+5561988887777')
        ->and(Cliente::query()->count())->toBe(2);
});

it('reconhece pelo telefone quem já foi cadastrado com ele, sem trocar o nome', function () {
    $joao = Cliente::factory()->create(['nome' => 'João Pedro', 'telefone' => '+5561999998888']);

    expect(app(GarantirCliente::class)->handle(null, 'Jão', '+5561999998888'))->toBe($joao->id)
        ->and($joao->refresh()->nome)->toBe('João Pedro')
        ->and(Cliente::query()->count())->toBe(1);
});

it('deixa sem cadastro quando não há escolha nem nome', function () {
    expect(app(GarantirCliente::class)->handle(null, '   ', '+5561999998888'))->toBeNull()
        ->and(app(GarantirCliente::class)->handle(null, null))->toBeNull()
        ->and(Cliente::query()->count())->toBe(0);
});
