/** Contas do Pix do link de agendamento (tela do cliente e agenda). */

/** Segundos que faltam até o prazo (ISO 8601), nunca negativo. */
export function segundosAte(prazo: string, agora: number = Date.now()): number {
    return Math.max(0, Math.ceil((new Date(prazo).getTime() - agora) / 1000));
}

/** Relógio "MM:SS" da reserva. */
export function relogio(segundos: number): string {
    const minutos = Math.floor(segundos / 60);

    return `${String(minutos).padStart(2, '0')}:${String(segundos % 60).padStart(2, '0')}`;
}

/** O que a agenda mostra no horário guardado: quantos minutos o Pix ainda tem. */
export function esperaDoPix(
    reservadoAte: string | null,
    agora: number = Date.now(),
): string {
    const segundos =
        reservadoAte === null ? 0 : segundosAte(reservadoAte, agora);

    return segundos === 0
        ? 'Pix vencido'
        : `Aguardando Pix · ${Math.ceil(segundos / 60)} min`;
}
