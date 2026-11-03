<?php

declare(strict_types=1);

use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Exceptions\GatewayIndisponivel;
use App\Jobs\ConfirmarPagamentoDoLink;
use App\Jobs\GerarPixDoLink;
use App\Models\Profissional;
use App\Pagamentos\GatewayFalso;
use Carbon\CarbonImmutable;

covers(GerarPixDoLink::class, ConfirmarPagamentoDoLink::class);

beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $this->barbeiro = Profissional::factory()->create();
});

it('gera o Pix na fila, um job por pagamento, com poucas tentativas', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, pagamento: ['cobranca_id' => null]);
    $job = new GerarPixDoLink($pagamento->id);

    dispatch_sync($job);

    expect($pagamento->refresh()->cobranca_id)->toBe('falso_'.$pagamento->id)
        ->and($job->uniqueId())->toBe($pagamento->id)
        ->and($job->tries)->toBe(3)
        ->and($job->backoff)->toBe([5, 15]);
});

it('libera o horário quando o Pix não sai depois das tentativas', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro, pagamento: ['cobranca_id' => null]);
    GatewayFalso::simularForaDoAr();

    (new GerarPixDoLink($pagamento->id))->failed(new GatewayIndisponivel('fora do ar'));

    expect($pagamento->refresh()->status)->toBe(StatusPagamento::Falhou)
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado);
});

it('confirma o Pix na fila, um job por cobrança', function () {
    $pagamento = horarioGuardadoPeloLink($this->barbeiro);
    GatewayFalso::simularPagamento((string) $pagamento->cobranca_id);
    $job = new ConfirmarPagamentoDoLink((string) $pagamento->cobranca_id);

    dispatch_sync($job);

    expect($pagamento->refresh()->status)->toBe(StatusPagamento::Pago)
        ->and($job->uniqueId())->toBe($pagamento->cobranca_id)
        ->and($job->tries)->toBe(5);
});
