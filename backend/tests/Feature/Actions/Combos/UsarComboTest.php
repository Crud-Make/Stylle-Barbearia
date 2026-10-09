<?php

declare(strict_types=1);

use App\Actions\Combos\UsarCombo;
use App\Models\Assinatura;
use App\Models\Atendimento;
use App\Models\Cliente;
use App\Models\Plano;
use App\Models\Servico;
use Illuminate\Validation\ValidationException;

covers(UsarCombo::class);

beforeEach(function () {
    $this->barba = Servico::factory()->create(['nome' => 'Barba']);
    $this->sobrancelha = Servico::factory()->create(['nome' => 'Sobrancelha']);
    $this->plano = Plano::factory()->create(['nome' => 'Combo Teste · Barba', 'quantidade_usos' => 2, 'validade_dias' => null]);
    $this->plano->servicos()->attach($this->barba->id);
    $this->cliente = Cliente::factory()->create();
    $this->combo = Assinatura::factory()->create(['plano_id' => $this->plano->id, 'cliente_id' => $this->cliente->id, 'fim' => null]);
});

it('gasta um uso: a barba vale preço ÷ usos e a sobrancelha sai de graça', function () {
    $atendimento = Atendimento::factory()->create(['cliente_id' => $this->cliente->id]);

    $gratis = app(UsarCombo::class)->handle($atendimento, $this->combo->id, [$this->barba->id, $this->sobrancelha->id]);

    expect($gratis)->toBe([$this->barba->id => '60.00', $this->sobrancelha->id => '0.00'])
        ->and($this->combo->usos()->sole()->atendimento_id)->toBe($atendimento->id)
        ->and($this->combo->refresh()->sobrancelha_atendimento_id)->toBe($atendimento->id);
});

it('recusa combo vencido e atendimento sem o serviço do combo', function () {
    $atendimento = Atendimento::factory()->create(['cliente_id' => $this->cliente->id, 'data' => '2026-09-18']);
    $this->combo->update(['inicio' => '2026-08-01', 'fim' => '2026-09-01']);

    expect(fn () => app(UsarCombo::class)->handle($atendimento, $this->combo->id, [$this->barba->id]))
        ->toThrow(ValidationException::class, 'Esse plano não está disponível para este cliente (vencido ou sem atendimentos).');

    $this->combo->update(['fim' => null]);
    expect(fn () => app(UsarCombo::class)->handle($atendimento, $this->combo->id, [$this->sobrancelha->id]))
        ->toThrow(ValidationException::class, 'O Combo Teste · Barba cobre só Barba.');
});
