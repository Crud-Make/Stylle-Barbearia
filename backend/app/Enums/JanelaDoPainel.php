<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Período que o barbeiro escolhe no Meu painel: o dia, a semana (segunda a domingo) ou o mês.
 */
enum JanelaDoPainel: string
{
    case Dia = 'dia';
    case Semana = 'semana';
    case Mes = 'mes';
}
