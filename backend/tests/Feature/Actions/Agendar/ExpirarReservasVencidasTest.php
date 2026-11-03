<?php

declare(strict_types=1);

use App\Actions\Agendar\ExpirarReservasVencidas;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\Profissional;
use Carbon\CarbonImmutable;

covers(ExpirarReservasVencidas::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create();
});

it('libera a reserva vencida: horário cancelado e Pix expirado', function () {
    $vencido = horarioGuardadoPeloLink($this->barbeiro, '2026-09-17 10:00', minutos: -1);
    $valendo = horarioGuardadoPeloLink($this->barbeiro, '2026-09-17 11:00', minutos: 5);

    expect(app(ExpirarReservasVencidas::class)->handle())->toBe(1)
        ->and($vencido->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado)
        ->and($vencido->agendamento->reservado_ate)->toBeNull()
        ->and($vencido->refresh()->status)->toBe(StatusPagamento::Expirado)
        ->and($valendo->agendamento->refresh()->status)->toBe(StatusAgendamento::AguardandoPagamento)
        ->and($valendo->refresh()->status)->toBe(StatusPagamento::Pendente);
});

it('libera só as do barbeiro pedido e não faz nada sem reserva vencida', function () {
    $outro = Profissional::factory()->create();
    $doOutro = horarioGuardadoPeloLink($outro, minutos: -1);
    horarioGuardadoPeloLink($this->barbeiro, minutos: -1);

    expect(app(ExpirarReservasVencidas::class)->handle($this->barbeiro->id))->toBe(1)
        ->and($doOutro->agendamento->refresh()->status)->toBe(StatusAgendamento::AguardandoPagamento)
        ->and(app(ExpirarReservasVencidas::class)->handle($this->barbeiro->id))->toBe(0);
});
