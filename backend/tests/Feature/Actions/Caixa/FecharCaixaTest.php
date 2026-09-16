<?php

declare(strict_types=1);

use App\Actions\Caixa\FecharCaixa;
use App\Data\Caixa\FecharCaixaData;
use App\Models\Caixa;
use App\Models\User;

covers(FecharCaixa::class);

it('fecha o caixa com o dinheiro contado e ignora um segundo fechamento', function () {
    $caixa = Caixa::factory()->create();
    $user = User::factory()->create();

    app(FecharCaixa::class)->handle(new FecharCaixaData(valorContado: '320.50', observacao: 'Faltou troco'), $caixa, $user);
    app(FecharCaixa::class)->handle(new FecharCaixaData(valorContado: '1.00', observacao: null), $caixa, User::factory()->create());

    expect($caixa->refresh())
        ->valor_contado->toBe('320.50')
        ->observacao_fechamento->toBe('Faltou troco')
        ->fechado_por->toBe($user->id)
        ->estaFechado()->toBeTrue();
});
