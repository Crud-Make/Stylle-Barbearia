<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Grupo do estilo no cardápio de cortes, usado no filtro da vitrine.
 */
enum CategoriaDeCorte: string
{
    case Degrade = 'degrade';
    case Social = 'social';
    case Moderno = 'moderno';
    case Infantil = 'infantil';
    case Barba = 'barba';
}
