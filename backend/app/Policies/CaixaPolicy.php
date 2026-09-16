<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Caixa;
use App\Models\User;
use App\Support\Hoje;

/**
 * Caixa: a equipe ativa vê; dono e atendente abrem, lançam atendimentos, registram saídas e fecham.
 * Caixa fechado não fecha de novo nem recebe lançamento, e só o caixa de hoje recebe lançamento.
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

    public function registrarSaida(User $user, Caixa $caixa): bool
    {
        return $this->fechar($user, $caixa) && $caixa->data->toDateString() === Hoje::data()->toDateString();
    }

    public function lancar(User $user, Caixa $caixa): bool
    {
        return $this->abrir($user) && ! $caixa->estaFechado() && $caixa->data->toDateString() === Hoje::data()->toDateString();
    }
}
