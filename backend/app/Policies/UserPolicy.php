<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\User;

/**
 * Pedidos de acesso: só o dono libera ou recusa, e só conta que ainda não tem profissional.
 */
final class UserPolicy
{
    public function liberarAcesso(User $user, User $conta): bool
    {
        return $user->papel() === Papel::Dono && $conta->profissional === null;
    }

    public function recusarAcesso(User $user, User $conta): bool
    {
        return $this->liberarAcesso($user, $conta);
    }
}
