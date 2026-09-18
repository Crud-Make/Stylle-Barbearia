<?php

declare(strict_types=1);

namespace App\Actions\Cadastros;

use App\Models\Cliente;

/**
 * Cliente do lançamento no caixa: o escolhido na busca ou, quando só o nome foi digitado, o cadastro
 * com esse nome (sem diferença de maiúsculas e espaços), criado na hora se ainda não existe. Sem
 * nenhum dos dois, o atendimento fica sem cadastro.
 */
final class GarantirCliente
{
    public function handle(?string $clienteId, ?string $nomeNovo): ?string
    {
        if ($clienteId !== null) {
            return $clienteId;
        }

        $nome = trim(preg_replace('/\s+/', ' ', $nomeNovo ?? '') ?? '');

        if ($nome === '') {
            return null;
        }

        $existente = Cliente::query()->whereRaw('lower(nome) = lower(?)', [$nome])->first(['id']);

        return ($existente ?? Cliente::query()->create(['nome' => $nome]))->id;
    }
}
