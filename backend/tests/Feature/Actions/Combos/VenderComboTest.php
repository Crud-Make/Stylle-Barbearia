<?php

declare(strict_types=1);

use App\Actions\Combos\VenderCombo;
use App\Data\Combos\VenderComboData;
use App\Enums\FormaPagamento;
use App\Models\Assinatura;
use App\Models\Cliente;
use App\Models\Plano;
use App\Models\Profissional;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

covers(VenderCombo::class, VenderComboData::class);

function vendaDeCombo(Plano $plano, array $campos = []): VenderComboData
{
    return new VenderComboData(...[
        'chaveIdempotencia' => (string) Str::uuid(),
        'planoId' => $plano->id,
        'clienteId' => Cliente::factory()->create()->id,
        'clienteNovo' => null,
        'vendedorId' => Profissional::factory()->create()->id,
        'formaPagamento' => FormaPagamento::Pix,
        'data' => '2026-09-18',
        ...$campos,
    ]);
}

it('vende o combo sem validade: começa no dia do caixa e não tem fim', function () {
    $master = Plano::factory()->create(['preco' => '100.00', 'validade_dias' => null]);

    $assinatura = app(VenderCombo::class)->handle(vendaDeCombo($master));

    expect($assinatura->refresh()->inicio->toDateString())->toBe('2026-09-18')
        ->and($assinatura->fim)->toBeNull()
        ->and($assinatura->valor_pago)->toBe('100.00');
});

it('com validade no plano, calcula o fim e cadastra o cliente pelo nome', function () {
    $antigo = Plano::factory()->create(['validade_dias' => 30]);

    $assinatura = app(VenderCombo::class)->handle(vendaDeCombo($antigo, ['clienteId' => null, 'clienteNovo' => 'Rikelme']));

    expect($assinatura->refresh()->fim?->toDateString())->toBe('2026-10-18')
        ->and($assinatura->cliente->nome)->toBe('Rikelme');
});

it('não vende duas vezes com a mesma chave, nem na corrida', function () {
    $plano = Plano::factory()->create();
    $dados = vendaDeCombo($plano);

    app(VenderCombo::class)->handle($dados);
    app(VenderCombo::class)->handle($dados);
    expect(Assinatura::query()->count())->toBe(1);

    Assinatura::creating(fn () => throw new UniqueConstraintViolationException('pgsql', 'insert', [], new PDOException('dup')));
    expect(fn () => app(VenderCombo::class)->handle(vendaDeCombo($plano)))->toThrow(UniqueConstraintViolationException::class);
});
