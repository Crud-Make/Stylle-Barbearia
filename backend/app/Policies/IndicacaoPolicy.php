<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Indicacao;
use App\Models\User;

/**
 * Indicações de clientes: toda a equipe registra (quem atende é quem fica sabendo), só o dono
 * apaga uma registrada por engano.
 */
final class IndicacaoPolicy
{
    public function create(User $user): bool
    {
        return $user->papel() !== null;
    }

    /**
     * Se a tela mostra a lixeira nas indicações.
     */
    public function deleteAny(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function delete(User $user, Indicacao $indicacao): bool
    {
        return $this->deleteAny($user);
    }
}
