<?php

declare(strict_types=1);

namespace App\Actions\Cardapio;

use App\Enums\StatusAgendamento;
use App\Exceptions\HorarioIndisponivel;
use App\Models\Agendamento;
use App\Models\EstiloDeCorte;

/**
 * Grava no horário o corte que o cliente escolheu no cardápio (ou limpa a escolha com null).
 * Vale para horário marcado ou já atendido; repetir o envio não muda nada.
 */
final class EscolherCorteDoHorario
{
    public function handle(Agendamento $agendamento, ?EstiloDeCorte $estilo): Agendamento
    {
        if (! in_array($agendamento->status, [StatusAgendamento::Agendado, StatusAgendamento::Atendido], true)) {
            throw new HorarioIndisponivel('Só dá para escolher o corte de horário marcado ou atendido.');
        }

        $agendamento->update(['estilo_de_corte_id' => $estilo?->id]);

        return $agendamento;
    }
}
