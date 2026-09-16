<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Caixa;
use App\Models\User;
use App\Support\Hoje;

/**
 * Caixa: a equipe ativa vê; dono e atendente abrem, fecham e lançam atendimentos. Caixa fechado não
 * fecha de novo, e só o caixa de hoje ainda aberto recebe lançamento.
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

    public function lancar(User $user, Caixa $caixa): bool
    {
        return $this->abrir($user) && ! $caixa->estaFechado() && $caixa->data->toDateString() === Hoje::data()->toDateString();
    }
}
