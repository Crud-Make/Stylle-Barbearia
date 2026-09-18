<?php

declare(strict_types=1);

use App\Actions\Cadastros\RecusarAcesso;
use App\Exceptions\AcessoIndisponivel;
use App\Models\Caixa;
use App\Models\Profissional;
use App\Models\User;
use Illuminate\Database\QueryException;

covers(RecusarAcesso::class);

it('apaga a conta que esperava liberação', function () {
    $conta = User::factory()->create();

    app(RecusarAcesso::class)->handle($conta);

    expect(User::query()->find($conta->id))->toBeNull();
});

it('não apaga conta já liberada', function () {
    $conta = User::factory()->create();
    Profissional::factory()->for($conta)->create();

    expect(fn () => app(RecusarAcesso::class)->handle($conta))
        ->toThrow(AcessoIndisponivel::class, 'Essa conta já foi liberada.');

    expect(User::query()->find($conta->id))->not->toBeNull();
});

it('não apaga conta pendente que já registrou movimento, como caixa aberto', function () {
    $conta = User::factory()->create();
    Caixa::factory()->create(['aberto_por' => $conta->id]);

    expect(fn () => app(RecusarAcesso::class)->handle($conta))
        ->toThrow(AcessoIndisponivel::class, 'Essa conta já registrou movimentos no sistema e não pode ser apagada.');

    expect(User::query()->find($conta->id))->not->toBeNull();
});

it('deixa passar outro erro do banco sem disfarçar de conta com movimentos', function () {
    $conta = User::factory()->create();
    $falha = new QueryException('pgsql', 'delete from users', [], new PDOException('conexão caiu'));
    User::deleting(fn () => throw $falha);

    expect(fn () => app(RecusarAcesso::class)->handle($conta))->toThrow(QueryException::class);
});
