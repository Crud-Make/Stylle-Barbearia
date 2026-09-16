<?php

declare(strict_types=1);

use App\Actions\Caixa\RegistrarSaida;
use App\Data\Caixa\RegistrarSaidaData;
use App\Enums\CategoriaDespesa;
use App\Enums\FormaPagamento;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\Profissional;
use App\Models\User;

covers(RegistrarSaida::class);

it('registra a saída no caixa do dia e não duplica no segundo envio com a mesma chave', function () {
    $caixa = Caixa::factory()->create(['data' => '2026-09-16']);
    $user = User::factory()->create();
    $profissional = Profissional::factory()->create();
    $dados = new RegistrarSaidaData(
        chaveIdempotencia: '0b7d7d1e-3f4c-4a55-9d0b-0f2a6e1c9a11',
        descricao: 'Vale do Neto',
        valor: '50.00',
        categoria: CategoriaDespesa::Vale,
        formaPagamento: FormaPagamento::Dinheiro,
        profissionalId: $profissional->id,
        descontarDaComissao: true,
    );

    $primeira = app(RegistrarSaida::class)->handle($dados, $caixa, $user);
    $segunda = app(RegistrarSaida::class)->handle($dados, $caixa, $user);

    expect($segunda->id)->toBe($primeira->id)
        ->and(Despesa::query()->count())->toBe(1)
        ->and($primeira->refresh())
        ->caixa_id->toBe($caixa->id)
        ->data->toDateString()->toBe('2026-09-16')
        ->valor->toBe('50.00')
        ->categoria->toBe(CategoriaDespesa::Vale)
        ->forma_pagamento->toBe(FormaPagamento::Dinheiro)
        ->profissional_id->toBe($profissional->id)
        ->descontar_da_comissao->toBeTrue()
        ->registrado_por->toBe($user->id);
});
