<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Cliente;
use App\Models\User;

/**
 * Clientes: a equipe consulta, só o dono cadastra e altera. Cliente não é excluído.
 */
final class ClientePolicy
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
    public function update(User $user, Cliente $cliente): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
