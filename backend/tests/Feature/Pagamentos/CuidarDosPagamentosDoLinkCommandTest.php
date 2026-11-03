<?php

declare(strict_types=1);

use App\Enums\StatusAgendamento;
use App\Jobs\ConfirmarPagamentoDoLink;
use App\Models\PagamentoDoLink;
use App\Models\Profissional;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Queue;

it('libera as reservas vencidas e manda conferir os Pix da última hora sem confirmação', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    Queue::fake();
    $barbeiro = Profissional::factory()->create();
    $vencido = horarioGuardadoPeloLink($barbeiro, '2026-09-17 10:00', minutos: -5);
    $valendo = horarioGuardadoPeloLink($barbeiro, '2026-09-17 11:00');
    horarioGuardadoPeloLink($barbeiro, '2026-09-17 12:00', minutos: -90);
    horarioGuardadoPeloLink($barbeiro, '2026-09-17 13:00', pagamento: ['cobranca_id' => null]);
    PagamentoDoLink::factory()->pago()->create();

    $this->artisan('agendar:pagamentos')
        ->expectsOutput('2 reserva(s) liberada(s), 2 Pix mandado(s) conferir.')
        ->assertSuccessful();

    expect($vencido->agendamento->refresh()->status)->toBe(StatusAgendamento::Cancelado);
    Queue::assertPushed(ConfirmarPagamentoDoLink::class, 2);
    Queue::assertPushed(ConfirmarPagamentoDoLink::class, fn (ConfirmarPagamentoDoLink $job): bool => in_array($job->cobrancaId, [$vencido->cobranca_id, $valendo->cobranca_id], true));
});

it('roda de minuto em minuto no agendador', function () {
    $this->artisan('schedule:list')->expectsOutputToContain('agendar:pagamentos')->assertSuccessful();
});
