<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Situação de um horário na agenda. Agendado e atendido ocupam o horário; aguardando pagamento
 * também, enquanto a reserva do Pix não vence (Agendamento::scopeOcupandoAgenda).
 */
enum StatusAgendamento: string
{
    case Agendado = 'agendado';
    case Atendido = 'atendido';
    case Faltou = 'faltou';
    case Cancelado = 'cancelado';
    /** Marcado pelo link e guardado até o Pix cair (docs/features/link-com-pagamento.md). */
    case AguardandoPagamento = 'aguardando_pagamento';
}
