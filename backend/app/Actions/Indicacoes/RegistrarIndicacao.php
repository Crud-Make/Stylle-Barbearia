<?php

declare(strict_types=1);

namespace App\Actions\Indicacoes;

use App\Data\Indicacoes\RegistrarIndicacaoData;
use App\Models\Indicacao;
use App\Models\User;
use App\Support\Hoje;

/**
 * Registra que um cliente trouxe outra pessoa, com a data de hoje no fuso da barbearia.
 * Idempotente pela chave gerada no formulário: o duplo clique devolve a indicação já gravada.
 */
final class RegistrarIndicacao
{
    public function handle(RegistrarIndicacaoData $dados, User $user): Indicacao
    {
        return Indicacao::query()->firstOrCreate(
            ['chave_idempotencia' => $dados->chaveIdempotencia],
            [
                'cliente_id' => $dados->clienteId,
                'indicado_nome' => $dados->indicadoNome,
                'data' => Hoje::data()->toDateString(),
                'registrado_por' => $user->id,
            ],
        );
    }
}
