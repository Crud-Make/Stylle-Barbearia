<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Models\Plano;
use Illuminate\Support\Facades\DB;

/**
 * A lixeira do "Editar plano" (docs/negocio.md, 29/11): plano nunca vendido sai de vez (os serviços
 * dele saem em cascata); plano com venda só sai da venda, para quem comprou seguir com o saldo.
 * Devolve true quando apagou de vez.
 */
final class ApagarPlano
{
    public function handle(Plano $plano): bool
    {
        return DB::transaction(function () use ($plano): bool {
            $travado = Plano::query()->lockForUpdate()->findOrFail($plano->id);

            if ($travado->assinaturas()->exists()) {
                $travado->update(['ativo' => false]);

                return false;
            }

            $travado->delete();

            return true;
        });
    }
}
