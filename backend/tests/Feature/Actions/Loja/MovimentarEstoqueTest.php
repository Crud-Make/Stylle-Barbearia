<?php

declare(strict_types=1);

use App\Actions\Loja\MovimentarEstoque;
use App\Data\Loja\MovimentarEstoqueData;
use App\Enums\TipoMovimentoLoja;
use App\Enums\TipoProduto;
use App\Models\MovimentoLoja;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

covers(MovimentarEstoque::class, MovimentarEstoqueData::class, TipoMovimentoLoja::class);

function movimento(TipoMovimentoLoja $tipo, int $quantidade, ?string $chave = null): MovimentarEstoqueData
{
    return new MovimentarEstoqueData($tipo, $quantidade, $tipo === TipoMovimentoLoja::Saida ? 'Perda' : null, $chave ?? (string) Str::uuid());
}

it('a primeira entrada começa a contagem e as próximas somam', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'estoque' => null]);
    $dono = User::factory()->create();

    app(MovimentarEstoque::class)->handle($pomada, movimento(TipoMovimentoLoja::Entrada, 10), $dono);
    $segunda = app(MovimentarEstoque::class)->handle($pomada, movimento(TipoMovimentoLoja::Entrada, 5), $dono);

    expect($pomada->refresh()->estoque)->toBe(15)
        ->and($segunda->registrado_por)->toBe($dono->id)
        ->and(MovimentoLoja::query()->count())->toBe(2);
});

it('a saída tira do estoque com o motivo e não passa do que tem', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Pomada', 'estoque' => 3]);
    $dono = User::factory()->create();

    $saida = app(MovimentarEstoque::class)->handle($pomada, movimento(TipoMovimentoLoja::Saida, 2), $dono);

    expect($pomada->refresh()->estoque)->toBe(1)->and($saida->motivo)->toBe('Perda');
    expect(fn () => app(MovimentarEstoque::class)->handle($pomada, movimento(TipoMovimentoLoja::Saida, 2), $dono))
        ->toThrow(ValidationException::class, 'Só há 1 de Pomada no estoque.');
});

it('produto sem contagem não tem de onde sair', function () {
    $kit = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'nome' => 'Kit', 'estoque' => null]);

    expect(fn () => app(MovimentarEstoque::class)->handle($kit, movimento(TipoMovimentoLoja::Saida, 1), User::factory()->create()))
        ->toThrow(ValidationException::class, 'Só há nenhuma unidade contada de Kit no estoque.');
});

it('a mesma chave não movimenta duas vezes', function () {
    $pomada = Produto::factory()->create(['tipo' => TipoProduto::Revenda, 'estoque' => 0]);
    $dados = movimento(TipoMovimentoLoja::Entrada, 4);
    $dono = User::factory()->create();

    app(MovimentarEstoque::class)->handle($pomada, $dados, $dono);
    app(MovimentarEstoque::class)->handle($pomada, $dados, $dono);

    expect($pomada->refresh()->estoque)->toBe(4)->and(MovimentoLoja::query()->count())->toBe(1);
});
