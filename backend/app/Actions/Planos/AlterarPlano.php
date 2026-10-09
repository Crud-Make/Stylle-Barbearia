<?php

declare(strict_types=1);

namespace App\Actions\Planos;

use App\Data\Planos\AlterarPlanoData;
use App\Models\Plano;

/**
 * Muda um plano à venda (aba Planos, só o dono): preço, quantos atendimentos dá e o prazo. Vale para
 * as vendas novas: quem já comprou segue com o que pagou (cada atendimento vale o valor pago ÷
 * atendimentos) e com o prazo de quando comprou.
 */
final class AlterarPlano
{
    public function handle(Plano $plano, AlterarPlanoData $dados): Plano
    {
        $plano->update([
            'preco' => $dados->preco,
            'quantidade_usos' => $dados->atendimentos,
            'validade_dias' => $dados->validadeDias,
        ]);

        return $plano;
    }
}
