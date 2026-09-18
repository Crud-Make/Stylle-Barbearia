<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Exceptions\AcessoIndisponivel;
use App\Models\Profissional;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Liga uma conta criada pelo cadastro a um integrante ativo da equipe. O papel dele passa a valer
 * para a conta. Dentro de transação com trava nas duas pontas: dois cliques em "Liberar" não ligam
 * a mesma conta a dois profissionais, nem dois logins ao mesmo profissional.
 */
final class LiberarAcesso
{
    public function handle(User $conta, Profissional $profissional): Profissional
    {
        return DB::transaction(function () use ($conta, $profissional): Profissional {
            $travado = Profissional::query()->lockForUpdate()->findOrFail($profissional->id);

            $this->conferir($conta, $travado);
            $travado->update(['user_id' => $conta->id]);

            return $travado;
        });
    }

    private function conferir(User $conta, Profissional $profissional): void
    {
        if (Profissional::query()->where('user_id', $conta->id)->lockForUpdate()->exists()) {
            throw new AcessoIndisponivel('Essa conta já foi liberada.');
        }

        if ($profissional->user_id !== null) {
            throw new AcessoIndisponivel("{$profissional->nome} já tem uma conta ligada.");
        }

        if (! $profissional->ativo) {
            throw new AcessoIndisponivel("{$profissional->nome} está desativado na equipe.");
        }
    }
}
