<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Quem marcou o horário (agendamentos.origem): a equipe na agenda ou o cliente pelo link.
 */
enum OrigemAgendamento: string
{
    case Balcao = 'balcao';
    case Link = 'link';
}
