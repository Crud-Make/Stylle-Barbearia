<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Data\Caixa\AbrirCaixaData;
use App\Models\Caixa;
use App\Models\User;

/**
 * Abre o caixa do dia com o fundo de troco. Idempotente: se o caixa do dia já existe (duplo
 * clique, outra atendente), devolve o existente sem mudar nada. O unique(data) garante no banco.
 */
final class AbrirCaixa
{
    public function handle(AbrirCaixaData $dados, User $user): Caixa
    {
        return Caixa::query()->firstOrCreate(
            ['data' => $dados->data->toDateString()],
            ['valor_abertura' => $dados->valorAbertura, 'aberto_por' => $user->id, 'aberto_em' => now()],
        );
    }
}
