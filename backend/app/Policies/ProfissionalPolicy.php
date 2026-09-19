<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Profissional;
use App\Models\User;

/**
 * Equipe e regras de comissão: a equipe consulta, só o dono cadastra e altera (inclusive desativar).
 */
final class ProfissionalPolicy
{
    /**
     * Qualquer integrante ativo da equipe consulta.
     */
    public function viewAny(User $user): bool
    {
        return $user->papel() !== null;
    }

    /**
     * Só o dono cadastra.
     */
    public function create(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    /**
     * Só o dono altera.
     */
    public function update(User $user, Profissional $profissional): bool
    {
        return $user->papel() === Papel::Dono;
    }

    /**
     * Valor faturado de um barbeiro: o dono vê o de todos; o barbeiro, só o próprio; atendente não vê
     * valores, como no Painel.
     */
    public function verFaturamento(User $user, string $profissionalId): bool
    {
        return match ($user->papel()) {
            Papel::Dono => true,
            Papel::Barbeiro => $user->profissional?->id === $profissionalId,
            default => false,
        };
    }
}
