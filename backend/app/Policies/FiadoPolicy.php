<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Fiado;
use App\Models\User;

/**
 * Fiado é do dono e das atendentes (quem opera o caixa): veem quem deve e dão baixa. Barbeiro não.
 */
final class FiadoPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    /**
     * Quem pode tocar em "Recebi". Se o caixa de hoje está aberto e se o fiado ainda está em aberto
     * é regra da baixa (ReceberFiado), que devolve o motivo na tela.
     */
    public function receber(User $user, Fiado $fiado): bool
    {
        return $this->viewAny($user);
    }
}
