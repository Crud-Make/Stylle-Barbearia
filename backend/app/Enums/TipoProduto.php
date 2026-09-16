<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Produto de revenda (tem vendedor) ou do expositor (sem vendedor).
 */
enum TipoProduto: string
{
    case Revenda = 'revenda';
    case Expositor = 'expositor';
}
