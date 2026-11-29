<?php

declare(strict_types=1);

use App\Actions\Planos\CriarPlano;
use App\Enums\Papel;
use App\Enums\TipoPlano;
use App\Http\Controllers\Planos\PlanoAVendaController;
use App\Http\Requests\Planos\CriarPlanoRequest;
use App\Models\Plano;
use App\Policies\PlanoPolicy;
use App\Queries\Planos\PlanosAVendaQuery;

covers(CriarPlano::class, CriarPlanoRequest::class, PlanoAVendaController::class, PlanoPolicy::class);

it('o dono cria um plano que já entra à venda, valendo cabelo e barba como os outros', function () {
    $this->actingAs(usuarioDaEquipe())->post(route('planos.criar'), ['nome' => 'Plano Gold', 'preco' => '150,00', 'atendimentos' => '3', 'validade_dias' => '30'])
        ->assertRedirect(route('planos.index'));

    $plano = Plano::query()->where('nome', 'Plano Gold')->firstOrFail();
    $master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();

    expect([$plano->preco, $plano->quantidade_usos, $plano->validade_dias, $plano->ativo, $plano->tipo])->toBe(['150.00', 3, 30, true, TipoPlano::Mensal])
        ->and($plano->servicos()->pluck('servicos.id')->sort()->values()->all())->toBe($master->servicos()->pluck('servicos.id')->sort()->values()->all())
        ->and(collect(app(PlanosAVendaQuery::class)->handle())->pluck('nome'))->toContain('Plano Gold');
});

it('recusa nome repetido, preço zero e quem não é o dono', function () {
    $this->actingAs(usuarioDaEquipe())->post(route('planos.criar'), ['nome' => 'Plano Master', 'preco' => '0', 'atendimentos' => '0', 'validade_dias' => '30'])
        ->assertSessionHasErrors(['nome' => 'Já existe um plano com esse nome.', 'preco', 'atendimentos']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->post(route('planos.criar'), ['nome' => 'Plano X', 'preco' => '10', 'atendimentos' => '1', 'validade_dias' => '30'])
        ->assertForbidden();

    expect(Plano::query()->where('nome', 'Plano X')->exists())->toBeFalse();
});
