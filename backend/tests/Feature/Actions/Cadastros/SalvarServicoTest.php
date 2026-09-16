<?php

declare(strict_types=1);

use App\Actions\Cadastros\SalvarServico;
use App\Data\SalvarServicoData;
use App\Enums\CategoriaServico;
use App\Models\Servico;

covers(SalvarServico::class);

it('creates a service with the table price and duration', function () {
    $servico = app(SalvarServico::class)->handle(new SalvarServicoData(
        nome: 'Luzes',
        categoria: CategoriaServico::Extra,
        preco: '120.00',
        duracaoMin: 90,
        ativo: true,
    ));

    expect($servico->refresh())
        ->nome->toBe('Luzes')
        ->categoria->toBe(CategoriaServico::Extra)
        ->preco->toBe('120.00')
        ->duracao_min->toBe(90)
        ->ativo->toBeTrue()
        ->and(Servico::query()->count())->toBe(1);
});

it('updates an existing service and can deactivate it without deleting', function () {
    $servico = Servico::factory()->create(['nome' => 'Corte', 'preco' => '30.00']);

    app(SalvarServico::class)->handle(new SalvarServicoData(
        nome: 'Corte degradê',
        categoria: CategoriaServico::Comum,
        preco: '35.50',
        duracaoMin: 45,
        ativo: false,
    ), $servico);

    expect($servico->refresh())
        ->nome->toBe('Corte degradê')
        ->preco->toBe('35.50')
        ->duracao_min->toBe(45)
        ->ativo->toBeFalse()
        ->and(Servico::query()->count())->toBe(1);
});
