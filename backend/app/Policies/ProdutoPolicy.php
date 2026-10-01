<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\Papel;
use App\Models\Produto;
use App\Models\User;

/**
 * Loja (produtos de revenda): a equipe ativa consulta; só o dono cadastra, altera e vê as vendas
 * de cada produto. Vender é do caixa (CaixaPolicy, lancar).
 */
final class ProdutoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->papel() !== null;
    }

    public function create(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }

    public function update(User $user, Produto $produto): bool
    {
        return $user->papel() === Papel::Dono;
    }

    /** O que saiu de cada produto, com a comissão de quem vendeu: só o dono. */
    public function verVendas(User $user): bool
    {
        return $user->papel() === Papel::Dono;
    }
}
