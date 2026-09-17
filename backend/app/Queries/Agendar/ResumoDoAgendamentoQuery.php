<?php

declare(strict_types=1);

namespace App\Queries\Agendar;

use App\Data\Agendar\AgendamentoConfirmadoData;
use App\Models\Agendamento;
use App\Support\Hoje;

/**
 * O que o cliente vê depois de marcar pelo link: quem atende, quando e o quê.
 */
final class ResumoDoAgendamentoQuery
{
    public function handle(string $agendamentoId): AgendamentoConfirmadoData
    {
        $agendamento = Agendamento::query()
            ->with(['cliente:id,nome', 'profissional:id,nome', 'servicos:id,nome'])
            ->findOrFail($agendamentoId);
        $inicio = $agendamento->inicio->setTimezone(Hoje::FUSO);

        return new AgendamentoConfirmadoData(
            cliente: $agendamento->cliente->nome ?? '',
            barbeiro: $agendamento->profissional->nome ?? '',
            data: $inicio->toDateString(),
            hora: $inicio->format('H:i'),
            servicos: $agendamento->servicos->pluck('nome')->implode(' + '),
        );
    }
}
