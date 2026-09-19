<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Cliente;
use App\Models\User;

/**
 * Clientes: a equipe consulta, só o dono cadastra e altera o cadastro. Quem marca horário corrige
 * nome, aniversário e WhatsApp pela agenda. Cliente não é excluído.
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

    /**
     * Correção rápida pela agenda: quem marca horário (dono e atendente).
     */
    public function corrigir(User $user, Cliente $cliente): bool
    {
        return in_array($user->papel(), [Papel::Dono, Papel::Atendente], true);
    }
}
