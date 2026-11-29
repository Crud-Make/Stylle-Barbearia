<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Plano;
use App\Models\User;

/**
 * Planos à venda (Master, Premium, VIP): só o dono muda preço, cabelos, barbas e prazo, cria e apaga.
 */
final class PlanoPolicy
{
    public function update(User $user, Plano $plano): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function create(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function delete(User $user, Plano $plano): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
