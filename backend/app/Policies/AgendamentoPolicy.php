<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Enums\StatusAgendamento;
use App\Models\Agendamento;
use App\Models\User;

/**
 * Agenda: a equipe ativa vê; dono e atendente marcam, remarcam, dão falta e cancelam em qualquer
 * coluna, como na planilha; o barbeiro faz o mesmo só na própria coluna (pedido de 08/10/2026, para o
 * app do barbeiro).
 */
final class AgendamentoPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }

    /** Marca em alguma coluna: dono e atendente em todas, o barbeiro na dele. */
    public function marcar(User $user): bool
    {
        return $user->papel() !== null;
    }

    /** Marca (ou remarca para) a coluna deste profissional. */
    public function marcarPara(User $user, string $profissionalId): bool
    {
        return match ($user->papel()) {
            Papel::Dono, Papel::Atendente => true,
            Papel::Barbeiro => $user->profissional?->id === $profissionalId,
            default => false,
        };
    }

    public function alterar(User $user, Agendamento $agendamento): bool
    {
        return $this->marcarPara($user, $agendamento->profissional_id) && $agendamento->estaMarcado();
    }

    /** Escolher o corte do cardápio: quem marca naquela coluna, em horário marcado ou atendido. */
    public function escolherCorte(User $user, Agendamento $agendamento): bool
    {
        return $this->marcarPara($user, $agendamento->profissional_id)
            && in_array($agendamento->status, [StatusAgendamento::Agendado, StatusAgendamento::Atendido], true);
    }
}
