<?php

declare(strict_types=1);

namespace App\Actions\Caixa;

use App\Data\Caixa\RegistrarSaidaData;
use App\Models\Caixa;
use App\Models\Despesa;
use App\Models\User;

/**
 * Registra uma saída de dinheiro no caixa do dia (conta, compra, vale). Idempotente pela chave
 * gerada no formulário: o duplo clique devolve a saída já gravada. O unique no banco garante.
 */
final class RegistrarSaida
{
    public function handle(RegistrarSaidaData $dados, Caixa $caixa, User $user): Despesa
    {
        return Despesa::query()->firstOrCreate(
            ['chave_idempotencia' => $dados->chaveIdempotencia],
            [
                'caixa_id' => $caixa->id,
                'data' => $caixa->data->toDateString(),
                'descricao' => $dados->descricao,
                'valor' => $dados->valor,
                'categoria' => $dados->categoria,
                'forma_pagamento' => $dados->formaPagamento,
                'profissional_id' => $dados->profissionalId,
                'descontar_da_comissao' => $dados->descontarDaComissao,
                'registrado_por' => $user->id,
            ],
        );
    }
}
