<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Servico;
use App\Models\User;

/**
 * Catálogo de serviços: a equipe consulta, só o dono cadastra e altera (preço, duração, desativar).
 */
final class ServicoPolicy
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
    public function update(User $user, Servico $servico): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
