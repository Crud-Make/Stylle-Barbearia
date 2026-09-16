<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Meio de pagamento aceito no caixa.
 */
enum FormaPagamento: string
{
    case Pix = 'pix';
    case Dinheiro = 'dinheiro';
    case Cartao = 'cartao';
}
