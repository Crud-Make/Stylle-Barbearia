<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\User;

/**
 * Meta de cortes: a equipe vê o progresso no painel, mas quem define o alvo (da barbearia ou de um
 * barbeiro) é só o dono.
 */
final class MetaPolicy
{
    public function salvar(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
