<?php

declare(strict_types=1);

use App\Actions\Planos\ApagarPlano;
use App\Enums\Papel;
use App\Http\Controllers\Planos\PlanoAVendaController;
use App\Http\Requests\Planos\ApagarPlanoRequest;
use App\Models\Assinatura;
use App\Models\Plano;
use App\Policies\PlanoPolicy;

covers(ApagarPlano::class, ApagarPlanoRequest::class, PlanoAVendaController::class, PlanoPolicy::class);

it('o dono apaga de vez um plano que nunca foi vendido', function () {
    $plano = Plano::factory()->create(['nome' => 'Plano Teste']);

    $this->actingAs(usuarioDaEquipe())->delete(route('planos.apagar', $plano))
        ->assertRedirect(route('planos.index'));

    expect(Plano::query()->find($plano->id))->toBeNull();
});

it('plano já vendido só sai da venda; quem comprou segue com ele', function () {
    $master = Plano::query()->where('nome', 'Plano Master')->firstOrFail();
    $assinatura = Assinatura::factory()->create(['plano_id' => $master->id]);

    $this->actingAs(usuarioDaEquipe())->delete(route('planos.apagar', $master))
        ->assertRedirect(route('planos.index'));

    expect($master->fresh()?->ativo)->toBeFalse()
        ->and($assinatura->fresh()?->plano_id)->toBe($master->id);
});

it('só o dono apaga plano', function () {
    $plano = Plano::factory()->create();

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->delete(route('planos.apagar', $plano))
        ->assertForbidden();

    expect(Plano::query()->find($plano->id))->not->toBeNull();
});
