<?php

declare(strict_types=1);

use App\Actions\Planos\AlterarPrazoDoPlano;
use App\Enums\Papel;
use App\Http\Controllers\Planos\PrazoDoPlanoController;
use App\Http\Requests\Planos\AlterarPrazoDoPlanoRequest;
use App\Models\Assinatura;
use App\Models\Plano;

covers(AlterarPrazoDoPlano::class, AlterarPrazoDoPlanoRequest::class, PrazoDoPlanoController::class);

it('muda até quando o plano vale, sem mexer no valor', function () {
    $plano = Assinatura::factory()->create(['inicio' => '2026-10-08', 'fim' => '2026-11-07', 'valor_pago' => '200.00']);

    $this->actingAs(usuarioDaEquipe(Papel::Atendente))->put(route('planos.prazo', $plano), ['fim' => '2026-12-07'])
        ->assertRedirect(route('planos.index'));

    expect($plano->refresh()->fim?->toDateString())->toBe('2026-12-07')->and($plano->valor_pago)->toBe('200.00');
});

it('recusa prazo antes do início e barbeiro não muda', function () {
    $plano = Assinatura::factory()->create(['inicio' => '2026-10-08', 'fim' => '2026-11-07']);

    $this->actingAs(usuarioDaEquipe())->put(route('planos.prazo', $plano), ['fim' => '2026-10-01'])
        ->assertSessionHasErrors(['fim' => 'O prazo não pode ser antes do início do plano.']);
    $this->actingAs(usuarioDaEquipe())->put(route('planos.prazo', $plano), ['fim' => ''])
        ->assertSessionHasErrors(['fim' => 'Escolha até quando o plano vale.']);
    $this->actingAs(usuarioDaEquipe(Papel::Barbeiro))->put(route('planos.prazo', $plano), ['fim' => '2026-12-07'])->assertForbidden();
});

it('os planos à venda valem 60 dias', function () {
    expect(Plano::query()->where('ativo', true)->pluck('validade_dias')->unique()->all())->toBe([60]);
});
