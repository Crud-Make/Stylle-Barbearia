<?php

declare(strict_types=1);

use App\Actions\Agendar\CobrarHorarioPeloLink;
use App\Enums\StatusPagamento;
use App\Models\Agendamento;
use App\Models\Servico;
use Carbon\CarbonImmutable;

covers(CobrarHorarioPeloLink::class);

it('cobra o total dos serviços pelo preço de agora, no prazo da reserva, uma vez só', function () {
    $this->travelTo(CarbonImmutable::parse('2026-09-16 10:00', 'America/Sao_Paulo'));
    $agendamento = Agendamento::factory()->aguardandoPagamento()->create();
    $agendamento->servicos()->attach([
        Servico::factory()->create(['preco' => '30.00'])->id,
        Servico::factory()->create(['preco' => '15.50'])->id,
    ]);

    $pagamento = app(CobrarHorarioPeloLink::class)->handle($agendamento);
    $denovo = app(CobrarHorarioPeloLink::class)->handle($agendamento);

    expect($pagamento->valor)->toBe('45.50')
        ->and($pagamento->status)->toBe(StatusPagamento::Pendente)
        ->and($pagamento->gateway)->toBe('falso')
        ->and($pagamento->expira_em->equalTo($agendamento->reservado_ate))->toBeTrue()
        ->and($denovo->id)->toBe($pagamento->id);
});
