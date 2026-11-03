<?php

declare(strict_types=1);

use App\Actions\Pagamentos\RegistrarFalhaNoPix;
use App\Enums\StatusAgendamento;
use App\Enums\StatusPagamento;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;

covers(RegistrarFalhaNoPix::class);

it('dá o Pix como falho e libera o horário guardado na hora', function () {
    $pagamento = horarioGuardadoPeloLink(Profissional::factory()->create(), pagamento: ['cobranca_id' => null]);

    app(RegistrarFalhaNoPix::class)->handle($pagamento->id);

    expect($pagamento->refresh()->status)->toBe(StatusPagamento::Falhou)
        ->and($pagamento->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado)
        ->and($pagamento->agendamento->reservado_ate)->toBeNull();
});

it('não mexe em pagamento que já não está pendente', function () {
    $pago = PagamentoDoLink::factory()->pago()->create();

    app(RegistrarFalhaNoPix::class)->handle($pago->id);

    expect($pago->refresh()->status)->toBe(StatusPagamento::Pago)
        ->and($pago->agendamento->refresh()->status)->toBe(StatusAgendamento::Agendado);
});
