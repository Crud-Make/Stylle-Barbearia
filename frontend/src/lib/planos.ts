import type { ServicoDoPlanoData } from '@/types';

export type Contagem = { texto: string; tom: 'ok' | 'perto' | 'acabando' };

/** O "reloginho" do plano: quantos dias faltam, com cor que esquenta perto do fim. */
export function contagemDoPlano(diasRestantes: number | null): Contagem {
    if (diasRestantes === null) {
        return { texto: 'Até usar tudo', tom: 'ok' };
    }

    if (diasRestantes <= 0) {
        return { texto: 'Vence hoje', tom: 'acabando' };
    }

    const texto =
        diasRestantes === 1 ? 'Falta 1 dia' : `Faltam ${diasRestantes} dias`;

    if (diasRestantes <= 3) {
        return { texto, tom: 'acabando' };
    }

    return { texto, tom: diasRestantes <= 7 ? 'perto' : 'ok' };
}

export type OpcaoDeVinda = { rotulo: string; servicoIds: string[] };

/**
 * Botões de vinda: um por serviço com saldo ("+ Cabelo") e, no plano mensal com dois ou mais
 * serviços com saldo, todos juntos ("+ Cabelo e Barba"). No combo o saldo é um só: um serviço
 * por vinda.
 */
export function opcoesDeVinda(
    servicos: ServicoDoPlanoData[],
    mensal: boolean,
): OpcaoDeVinda[] {
    const comSaldo = servicos.filter((servico) => servico.restam > 0);
    const sozinhos = comSaldo.map((servico) => ({
        rotulo: servico.nome,
        servicoIds: [servico.id],
    }));

    if (!mensal || comSaldo.length < 2) {
        return sozinhos;
    }

    return [
        ...sozinhos,
        {
            rotulo: comSaldo.map((servico) => servico.nome).join(' e '),
            servicoIds: comSaldo.map((servico) => servico.id),
        },
    ];
}

/** "2026-10-12" → "12/10", o que cabe no quadradinho. */
export function diaEMes(iso: string): string {
    const [, mes, dia] = iso.split('-');

    return `${dia}/${mes}`;
}

/** Emoji de cada plano: 👑 Master, 💎 Premium, ⭐ VIP; combo antigo 🎟️. */
export function emojiDoPlano(nome: string): string {
    const plano = nome.toLowerCase();

    if (plano.startsWith('plano master')) {
        return '👑';
    }

    if (plano.startsWith('plano premium')) {
        return '💎';
    }

    return plano.startsWith('plano vip') ? '⭐' : '🎟️';
}
