<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Exceptions\AcessoIndisponivel;
use App\Models\Profissional;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Apaga uma conta criada pelo cadastro que o dono não reconhece. Só conta ainda pendente: quem já
 * foi liberado continua (para tirar o acesso, o dono desativa o profissional). Conta que já assinou
 * algum registro (abriu caixa, lançou saída ou movimento do expositor) também fica: o banco recusa
 * apagar por causa das chaves estrangeiras, e o histórico precisa continuar dizendo quem fez.
 */
final class RecusarAcesso
{
    /** SQLSTATE do Postgres para linha ainda referenciada por outra tabela. */
    private const string VIOLACAO_DE_CHAVE_ESTRANGEIRA = '23503';

    public function handle(User $conta): void
    {
        if (Profissional::query()->where('user_id', $conta->id)->exists()) {
            throw new AcessoIndisponivel('Essa conta já foi liberada.');
        }

        // Transação própria (savepoint se já houver uma): a recusa do banco desfaz só esta tentativa.
        try {
            DB::transaction(fn () => $conta->delete());
        } catch (QueryException $erro) {
            if ($erro->getCode() !== self::VIOLACAO_DE_CHAVE_ESTRANGEIRA) {
                throw $erro;
            }

            throw new AcessoIndisponivel('Essa conta já registrou movimentos no sistema e não pode ser apagada.', previous: $erro);
        }
    }
}
