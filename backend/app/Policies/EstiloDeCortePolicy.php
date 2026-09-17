<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\EstiloDeCorte;
use App\Models\User;

/**
 * Cardápio de cortes: a equipe mostra ao cliente, só o dono cadastra, troca foto e tira da vitrine.
 */
final class EstiloDeCortePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function create(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function update(User $user, EstiloDeCorte $estilo): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
