<?php

declare(strict_types=1);

namespace App\Actions\Fiado;

use App\Data\Fiado\ReceberFiadoData;
use App\Exceptions\FiadoNaoRecebido;
use App\Models\Caixa;
use App\Models\Fiado;
use App\Models\User;
use App\Support\Hoje;
use Illuminate\Support\Facades\DB;

/**
 * "Recebi" do fiado (docs/negocio.md, 27/09): baixa total, com a data de hoje, a forma e quem
 * recebeu. O valor entra no caixa de hoje pela CaixaDoDiaQuery (fiados com quitado_em = hoje), então
 * o caixa de hoje precisa estar aberto. A linha fica travada durante a baixa: dois "Recebi" ao mesmo
 * tempo não pagam o fiado duas vezes.
 */
final class ReceberFiado
{
    public function handle(Fiado $fiado, ReceberFiadoData $dados, User $user): Fiado
    {
        return DB::transaction(function () use ($fiado, $dados, $user): Fiado {
            $travado = Fiado::query()->lockForUpdate()->findOrFail($fiado->id);

            if ($travado->estaQuitado()) {
                throw new FiadoNaoRecebido('Esse débito já foi recebido.');
            }

            if (! Caixa::query()->doDia(Hoje::data())->whereNull('fechado_em')->exists()) {
                throw new FiadoNaoRecebido('Abra o caixa de hoje para receber o pagamento.');
            }

            $travado->update([
                'quitado_em' => Hoje::data()->toDateString(),
                'forma_pagamento_quitacao' => $dados->forma,
                'quitado_por' => $user->id,
            ]);

            return $travado;
        });
    }
}
