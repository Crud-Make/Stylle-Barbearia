<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\User;

/**
 * Financeiro do mês: só o dono vê o consolidado (entradas, comissões, saídas, lucro) e fecha o mês.
 */
final class FechamentoMensalPolicy
{
    public function ver(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function fechar(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
