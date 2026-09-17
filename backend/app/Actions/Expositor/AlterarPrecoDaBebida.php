<?php

declare(strict_types=1);

namespace App\Actions\Expositor;

use App\Data\Expositor\AlterarPrecoDaBebidaData;
use App\Models\Produto;

/**
 * Novo preço de uma bebida do expositor, feito pelo dono. Vale para as próximas vendas: a venda
 * já registrada guarda o valor da hora em que foi feita.
 *
 * Idempotente por natureza: repetir o mesmo preço não muda nada.
 */
final class AlterarPrecoDaBebida
{
    public function handle(Produto $produto, AlterarPrecoDaBebidaData $dados): Produto
    {
        $produto->update(['preco' => $dados->preco]);

        return $produto;
    }
}
