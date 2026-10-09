<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Assinatura;
use App\Models\User;

/**
 * Planos dos clientes (docs/negocio.md, 05/10): dono e atendentes veem quem é do plano e corrigem um
 * plano lançado errado (Alterar) ou o excluem (aba Planos). Barbeiro não. A venda é no caixa (CaixaPolicy, lancar).
 */
final class AssinaturaPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }

    public function update(User $user, Assinatura $assinatura): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Assinatura $assinatura): bool
    {
        return $this->viewAny($user);
    }
}
