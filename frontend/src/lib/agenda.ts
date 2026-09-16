import type { BarbeiroNaAgendaData } from '@/types';

/** Altura, em pixels, de cada faixa de 30 minutos na grade. */
export const ALTURA_DA_FAIXA = 44;
export const PASSO_MIN = 30;

/** "09:30" → 570. */
export function paraMinutos(hora: string): number {
    const [h, m] = hora.split(':').map(Number);

    return h * 60 + m;
}

/** 570 → "09:30". */
export function paraHora(minutos: number): string {
    const h = Math.floor(minutos / 60);
    const m = minutos % 60;

    return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

/** Do começo mais cedo ao fim mais tarde entre quem trabalha no dia; null se ninguém trabalha. */
export function faixaDoDia(
    barbeiros: BarbeiroNaAgendaData[],
): { inicio: number; fim: number } | null {
    const trabalhando = barbeiros.filter((b) => b.inicio && b.fim);

    if (trabalhando.length === 0) {
        return null;
    }

    return {
        inicio: Math.min(...trabalhando.map((b) => paraMinutos(b.inicio!))),
        fim: Math.max(...trabalhando.map((b) => paraMinutos(b.fim!))),
    };
}

/** Horas de cada faixa de 30 min entre início e fim: [540, 570, ...]. */
export function faixas(inicio: number, fim: number): number[] {
    const lista: number[] = [];

    for (let m = inicio; m < fim; m += PASSO_MIN) {
        lista.push(m);
    }

    return lista;
}

/** A faixa está dentro da jornada do barbeiro e fora do almoço. */
export function faixaLivreNaJornada(
    barbeiro: BarbeiroNaAgendaData,
    minuto: number,
): boolean {
    if (!barbeiro.inicio || !barbeiro.fim) {
        return false;
    }

    const dentro =
        minuto >= paraMinutos(barbeiro.inicio) &&
        minuto + PASSO_MIN <= paraMinutos(barbeiro.fim);
    const noAlmoco =
        barbeiro.almocoInicio !== null &&
        barbeiro.almocoFim !== null &&
        minuto < paraMinutos(barbeiro.almocoFim) &&
        minuto + PASSO_MIN > paraMinutos(barbeiro.almocoInicio);

    return dentro && !noAlmoco;
}

/** Posição vertical (top e altura) de um intervalo na grade que começa em `inicioDaGrade`. */
export function posicaoNaGrade(
    inicioDaGrade: number,
    de: string,
    ate: string,
): { top: number; height: number } {
    const escala = ALTURA_DA_FAIXA / PASSO_MIN;

    return {
        top: (paraMinutos(de) - inicioDaGrade) * escala,
        height: (paraMinutos(ate) - paraMinutos(de)) * escala,
    };
}

/** Soma das durações dos serviços escolhidos, em "1h30" ou "45 min". */
export function formatarDuracao(minutos: number): string {
    if (minutos < 60) {
        return `${minutos} min`;
    }

    const resto = minutos % 60;

    return resto === 0
        ? `${minutos / 60}h`
        : `${Math.floor(minutos / 60)}h${String(resto).padStart(2, '0')}`;
}

/** Dia de hoje em ISO no fuso da barbearia. */
export function hojeIso(): string {
    return new Date().toLocaleDateString('en-CA', {
        timeZone: 'America/Sao_Paulo',
    });
}

/** Minutos desde a meia-noite, agora, no fuso da barbearia. */
export function agoraEmMinutos(): number {
    const [h, m] = new Date()
        .toLocaleTimeString('pt-BR', {
            timeZone: 'America/Sao_Paulo',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        })
        .split(':')
        .map(Number);

    return h * 60 + m;
}

/** Texto sem acento e em minúsculas, para busca. */
export function normalizar(texto: string): string {
    return texto
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase();
}

/** Clientes cujo nome ou telefone casa com o termo digitado, até `limite`. */
export function filtrarClientes<
    T extends { nome: string; telefone: string | null },
>(clientes: T[], termo: string, limite = 6): T[] {
    const texto = normalizar(termo.trim());
    const digitos = termo.replace(/\D/g, '');

    if (texto === '') {
        return [];
    }

    return clientes
        .filter(
            (c) =>
                normalizar(c.nome).includes(texto) ||
                (digitos.length >= 3 && (c.telefone ?? '').includes(digitos)),
        )
        .slice(0, limite);
}
