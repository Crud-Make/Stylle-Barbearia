<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\User;

/**
 * Agenda: a equipe ativa vê; dono e atendente marcam, dão falta e cancelam, como na planilha.
 */
final class AgendamentoPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function marcar(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    public function alterar(User $user, Agendamento $agendamento): bool
    {
        return $this->marcar($user) && $agendamento->estaMarcado();
    }

    /** Escolher o corte do cardápio: quem marca, em horário marcado ou atendido. */
    public function escolherCorte(User $user, Agendamento $agendamento): bool
    {
        return $this->marcar($user) && in_array($agendamento->status, [StatusAgendamento::Agendado, StatusAgendamento::Atendido], true);
    }
}
