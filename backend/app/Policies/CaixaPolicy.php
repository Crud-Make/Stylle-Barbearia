<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Caixa;
use App\Models\User;

/**
 * Caixa: a equipe ativa vê; dono e atendente abrem e fecham. Caixa fechado não fecha de novo.
 */
final class CaixaPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function abrir(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    public function fechar(User $user, Caixa $caixa): bool
    {
        return $this->abrir($user) && ! $caixa->estaFechado();
    }
}
