<?php

declare(strict_types=1);

namespace App\Actions\Agenda;

use App\Enums\StatusAgendamento;
use App\Models\Agendamento;

/**
 * Marca falta ou cancela um horário ainda marcado. Cancelar libera a vaga na agenda. Repetir o
 * envio não muda nada: horário que já saiu de "agendado" fica como está.
 */
final class AlterarSituacaoDoHorario
{
    public function handle(Agendamento $agendamento, StatusAgendamento $situacao): Agendamento
    {
        if ($agendamento->estaMarcado()) {
            $agendamento->update(['status' => $situacao]);
        }

        return $agendamento;
    }
}
