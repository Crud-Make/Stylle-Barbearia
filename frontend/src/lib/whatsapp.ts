import { formatarDataPorExtenso } from '@/lib/formato';
import type { AgendamentoConfirmadoData } from '@/types';

/** A mensagem que o cliente manda para a barbearia confirmando o horário marcado no link. */
export function mensagemDeConfirmacao(
    agendamento: AgendamentoConfirmadoData,
): string {
    return [
        'Olá! Agendamento confirmado ✅',
        `Nome: ${agendamento.cliente}`,
        `Quando: ${formatarDataPorExtenso(agendamento.data)}, às ${agendamento.hora}`,
        `Barbeiro: ${agendamento.barbeiro}`,
        `Serviços: ${agendamento.servicos}`,
    ].join('\n');
}

/** Link do wa.me que abre a conversa com a barbearia (número só com dígitos) e a mensagem pronta. */
export function linkDoWhatsapp(numero: string, mensagem: string): string {
    return `https://wa.me/${numero}?text=${encodeURIComponent(mensagem)}`;
}
