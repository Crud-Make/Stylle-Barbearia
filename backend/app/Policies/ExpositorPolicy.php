<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\User;

/**
 * Expositor (registrada para MovimentoExpositor): a equipe ativa vê; dono e atendente repõem;
 * só o dono ajusta a contagem.
 */
final class ExpositorPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function repor(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    public function ajustar(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
