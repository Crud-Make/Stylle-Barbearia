<?php

declare(strict_types=1);

namespace App\Actions\Fiado;

use App\Data\Fiado\LancarFiadoData;
use App\Models\Fiado;

/**
 * Lança à mão um cliente inadimplente, sem passar pelo caixa (ex.: débito antigo da planilha).
 * Idempotente pela chave gerada no formulário: o duplo clique devolve o débito já gravado.
 */
final class LancarFiado
{
    public function handle(LancarFiadoData $dados): Fiado
    {
        return Fiado::query()->firstOrCreate(
            ['chave_idempotencia' => $dados->chaveIdempotencia],
            [
                'cliente_id' => $dados->clienteId,
                'valor' => $dados->valor,
                'data' => $dados->data,
                'descricao' => $dados->descricao,
            ],
        );
    }
}
