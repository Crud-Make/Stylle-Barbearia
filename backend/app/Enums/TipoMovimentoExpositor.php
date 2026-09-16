<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Movimento de estoque do expositor: reposição, venda no caixa ou acerto de contagem.
 */
enum TipoMovimentoExpositor: string
{
    case Entrada = 'entrada';
    case Saida = 'saida';
    case Ajuste = 'ajuste';
}
