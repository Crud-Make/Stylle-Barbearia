<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Categoria do serviço no catálogo; combo e extra contam em metas próprias.
 */
enum CategoriaServico: string
{
    case Comum = 'comum';
    case Extra = 'extra';
    case Combo = 'combo';
}
