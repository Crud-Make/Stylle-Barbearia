<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Data\Planos\AlterarAssinaturaData;
use App\Models\Assinatura;

/**
 * Corrige um plano lançado errado: o cliente, quem vendeu e a observação. Plano, valor, saldo e
 * validade não mudam por aqui (docs/negocio.md, 05/10).
 */
final class AlterarAssinatura
{
    public function handle(Assinatura $assinatura, AlterarAssinaturaData $dados): Assinatura
    {
        $assinatura->update([
            'cliente_id' => $dados->clienteId,
            'vendedor_id' => $dados->vendedorId,
            'observacao' => $dados->observacao,
        ]);

        return $assinatura;
    }
}
