<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

/**
 * Painel do dia: é da equipe ativa (dono, atendente, barbeiro). O que cada papel enxerga
 * dentro dele é decidido em ResumoDoDiaData::paraPapel().
 */
final class PainelPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }
}
