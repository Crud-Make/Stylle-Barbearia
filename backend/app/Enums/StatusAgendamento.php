<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Situação de um horário na agenda; só agendado e atendido ocupam o horário.
 */
enum StatusAgendamento: string
{
    case Agendado = 'agendado';
    case Atendido = 'atendido';
    case Faltou = 'faltou';
    case Cancelado = 'cancelado';
}
