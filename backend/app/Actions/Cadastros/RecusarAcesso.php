<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Exceptions\AcessoIndisponivel;
use App\Models\Profissional;
use App\Models\User;

/**
 * Apaga uma conta criada pelo cadastro que o dono não reconhece. Só conta ainda pendente: quem já
 * foi liberado continua (para tirar o acesso, o dono desativa o profissional).
 */
final class RecusarAcesso
{
    public function handle(User $conta): void
    {
        if (Profissional::query()->where('user_id', $conta->id)->exists()) {
            throw new AcessoIndisponivel('Essa conta já foi liberada.');
        }

        $conta->delete();
    }
}
