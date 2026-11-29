<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * Situação do Pix cobrado pelo link de agendamento.
 */
enum StatusPagamento: string
{
    /** Pix gerado (ou gerando), esperando o cliente pagar. */
    case Pendente = 'pendente';
    case Pago = 'pago';
    /** A reserva de 15 minutos venceu sem pagamento: o horário foi liberado. */
    case Expirado = 'expirado';
    /** Pagou depois de a reserva vencer e o horário já tinha sido pego: a atendente resolve. */
    case PagoSemHorario = 'pago_sem_horario';
    /** O gateway não gerou o Pix: o horário foi liberado na hora. */
    case Falhou = 'falhou';
}
