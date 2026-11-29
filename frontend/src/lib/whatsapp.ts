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

/** A confirmação que a barbearia manda ao cliente pela agenda, com o primeiro nome dele. */
export function confirmacaoParaOCliente(horario: {
    cliente: string;
    dia: string;
    hora: string;
    barbeiro: string;
    servicos: string;
}): string {
    const primeiroNome = horario.cliente.split(' ')[0];

    return [
        `Olá, ${primeiroNome}! Seu agendamento está confirmado ✅`,
        `${formatarDataPorExtenso(horario.dia)}, às ${horario.hora}`,
        `Barbeiro: ${horario.barbeiro}`,
        `Serviços: ${horario.servicos}`,
    ].join('\n');
}

/** Abre direto o WhatsApp instalado no PC (Windows/Mac), na conversa e com a mensagem escrita. */
export function linkDoAppDoWhatsapp(numero: string, mensagem: string): string {
    return `whatsapp://send?phone=${numero}&text=${encodeURIComponent(mensagem)}`;
}

/** Telefone em E.164 ("+5561999998888") só com dígitos, como o wa.me pede. */
export function numeroParaOWhatsapp(telefone: string): string {
    return telefone.replace(/\D/g, '');
}
