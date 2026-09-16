<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Data\Caixa\FecharCaixaData;
use App\Models\Caixa;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Fecha o caixa com o dinheiro contado na gaveta. Idempotente: caixa já fechado fica como está.
 */
final class FecharCaixa
{
    public function handle(FecharCaixaData $dados, Caixa $caixa, User $user): Caixa
    {
        return DB::transaction(function () use ($dados, $caixa, $user): Caixa {
            $atual = Caixa::query()->lockForUpdate()->findOrFail($caixa->id);

            if ($atual->estaFechado()) {
                return $atual;
            }

            $atual->fill([
                'valor_contado' => $dados->valorContado,
                'observacao_fechamento' => $dados->observacao,
                'fechado_por' => $user->id,
                'fechado_em' => now(),
            ])->save();

            return $atual;
        });
    }
}
