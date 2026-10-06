<?php

declare(strict_types=1);

namespace App\Actions\Fiado;

use App\Data\Fiado\AlterarFiadoData;
use App\Exceptions\FiadoNaoAlterado;
use App\Models\Fiado;
use Illuminate\Support\Facades\DB;

/**
 * Corrige o valor, a data ou a descrição de um débito em aberto. Pago não muda: o valor já entrou
 * no caixa do dia em que foi recebido. A linha fica travada para não cruzar com um "Recebi".
 */
final class AlterarFiado
{
    public function handle(Fiado $fiado, AlterarFiadoData $dados): Fiado
    {
        return DB::transaction(function () use ($fiado, $dados): Fiado {
            $travado = Fiado::query()->lockForUpdate()->findOrFail($fiado->id);

            if ($travado->estaQuitado()) {
                throw new FiadoNaoAlterado('Esse débito já foi pago e não pode mais ser alterado.');
            }

            $travado->update([
                'valor' => $dados->valor,
                'data' => $dados->data,
                'descricao' => $dados->descricao,
            ]);

            return $travado;
        });
    }
}
