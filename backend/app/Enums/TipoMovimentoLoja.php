<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Movimento de estoque da loja: mercadoria que chegou, que saiu sem venda (perda, uso no salão)
 * ou que foi vendida no caixa.
 */
enum TipoMovimentoLoja: string
{
    case Entrada = 'entrada';
    case Saida = 'saida';
    case Venda = 'venda';

    /** Quanto o movimento soma ao estoque: +1 na entrada, −1 na saída e na venda. */
    public function sinal(): int
    {
        return $this === self::Entrada ? 1 : -1;
    }
}
