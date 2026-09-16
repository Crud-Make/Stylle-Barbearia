<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Janela de apuração de metas, comissões e bônus.
 */
enum Periodo: string
{
    case Semanal = 'semanal';
    case Mensal = 'mensal';
}
