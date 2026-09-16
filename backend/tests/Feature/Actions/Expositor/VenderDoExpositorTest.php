<?php

declare(strict_types=1);

use App\Actions\Expositor\VenderDoExpositor;
use App\Data\Expositor\VenderDoExpositorData;
use App\Enums\FormaPagamento;
use App\Enums\TipoMovimentoExpositor;
use App\Models\MovimentoExpositor;
use App\Models\Produto;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

covers(VenderDoExpositor::class);

beforeEach(fn () => $this->travelTo(CarbonImmutable::parse('2026-09-16 22:30:00', 'America/Sao_Paulo')));

function venda(Produto $produto, int $quantidade, ?string $chave = null): VenderDoExpositorData
{
    return new VenderDoExpositorData($chave ?? (string) Str::uuid(), $produto->id, $quantidade, FormaPagamento::Dinheiro);
}

it('vende no dia de São Paulo, sem vendedor nem comissão, e baixa o estoque com o movimento de saída', function () {
    $heineken = Produto::factory()->expositor()->create(['nome' => 'Heineken', 'preco' => '10.00', 'estoque' => 10]);
    $user = User::factory()->create();

    $venda = app(VenderDoExpositor::class)->handle(venda($heineken, 2), $user);

    expect($venda->refresh())
        ->data->toDateString()->toBe('2026-09-16')
        ->vendedor_id->toBeNull()
        ->quantidade->toBe(2)
        ->valor_total->toBe('20.00')
        ->comissao_valor->toBe('0.00')
        ->forma_pagamento->toBe(FormaPagamento::Dinheiro)
        ->and($heineken->refresh()->estoque)->toBe(8)
        ->and(MovimentoExpositor::query()->sole())
        ->tipo->toBe(TipoMovimentoExpositor::Saida)
        ->quantidade->toBe(2)
        ->venda_id->toBe($venda->id)
        ->registrado_por->toBe($user->id);
});

it('devolve a mesma venda para a mesma chave sem baixar o estoque de novo', function () {
    $fanta = Produto::factory()->expositor()->create(['estoque' => 5]);
    $chave = (string) Str::uuid();
    $user = User::factory()->create();

    $primeira = app(VenderDoExpositor::class)->handle(venda($fanta, 1, $chave), $user);
    $segunda = app(VenderDoExpositor::class)->handle(venda($fanta, 1, $chave), $user);

    expect($segunda->id)->toBe($primeira->id)
        ->and($fanta->refresh()->estoque)->toBe(4)
        ->and(MovimentoExpositor::query()->count())->toBe(1);
});

it('recusa vender mais do que há no expositor', function () {
    $uva = Produto::factory()->expositor()->create(['nome' => 'Uva', 'estoque' => 1]);

    expect(fn () => app(VenderDoExpositor::class)->handle(venda($uva, 2), User::factory()->create()))
        ->toThrow(ValidationException::class, 'Sem estoque suficiente de Uva (restam 1).')
        ->and($uva->refresh()->estoque)->toBe(1)
        ->and(MovimentoExpositor::query()->count())->toBe(0);
});
