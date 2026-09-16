import type { BarbeiroNaAgendaData, HorarioMarcadoData } from '@/types';

export const PASSO_MIN = 30;

/** "09:30" → 570. */
export function paraMinutos(hora: string): number {
    const [h, m] = hora.split(':').map(Number);

    return h * 60 + m;
}

/** 570 → "09:30". */
export function paraHora(minutos: number): string {
    const h = Math.floor(minutos / 60);

    return `${String(h).padStart(2, '0')}:${String(minutos % 60).padStart(2, '0')}`;
}

/** Dia de hoje em ISO no fuso da barbearia. */
export function hojeIso(): string {
    return new Date().toLocaleDateString('en-CA', {
        timeZone: 'America/Sao_Paulo',
    });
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

/** Começo de cada faixa de 30 min entre início e fim: [540, 570, ...]. */
export function faixas(inicio: number, fim: number): number[] {
    const lista: number[] = [];

    for (let m = inicio; m < fim; m += PASSO_MIN) {
        lista.push(m);
    }

    return lista;
}

export type SituacaoDaFaixa = 'fora' | 'almoco' | 'livre';

/** Fora da jornada, no almoço ou livre para marcar (sem olhar os horários marcados). */
export function situacaoDaFaixa(
    barbeiro: BarbeiroNaAgendaData,
    minuto: number,
): SituacaoDaFaixa {
    if (
        !barbeiro.inicio ||
        !barbeiro.fim ||
        minuto < paraMinutos(barbeiro.inicio) ||
        minuto + PASSO_MIN > paraMinutos(barbeiro.fim)
    ) {
        return 'fora';
    }

    const noAlmoco =
        barbeiro.almocoInicio !== null &&
        barbeiro.almocoFim !== null &&
        minuto < paraMinutos(barbeiro.almocoFim) &&
        minuto + PASSO_MIN > paraMinutos(barbeiro.almocoInicio);

    return noAlmoco ? 'almoco' : 'livre';
}

function ocupa(horario: HorarioMarcadoData): boolean {
    return horario.status === 'agendado' || horario.status === 'atendido';
}

function sobrepoe(a: HorarioMarcadoData, de: number, ate: number): boolean {
    return paraMinutos(a.inicio) < ate && paraMinutos(a.fim) > de;
}

/** O que aparece na grade: quem ocupa a vaga e as faltas que não ficaram embaixo de outro cliente. */
export function horariosVisiveis(
    horarios: HorarioMarcadoData[],
): HorarioMarcadoData[] {
    const ativos = horarios.filter(ocupa);

    return horarios.filter(
        (h) =>
            ocupa(h) ||
            (h.status === 'faltou' &&
                !ativos.some((a) =>
                    sobrepoe(a, paraMinutos(h.inicio), paraMinutos(h.fim)),
                )),
    );
}

/** Linha (0 = primeira faixa) e quantas faixas o horário cobre na grade. */
export function lugarNaGrade(
    inicioDaGrade: number,
    horario: HorarioMarcadoData,
): { linha: number; faixas: number } {
    const linha = Math.floor(
        (paraMinutos(horario.inicio) - inicioDaGrade) / PASSO_MIN,
    );
    const fim = Math.ceil(
        (paraMinutos(horario.fim) - inicioDaGrade) / PASSO_MIN,
    );

    return { linha, faixas: Math.max(1, fim - linha) };
}

/** Começos de faixa em que dá para marcar com o barbeiro: na jornada, fora do almoço e vagos. */
export function vagasLivres(
    barbeiro: BarbeiroNaAgendaData,
    horarios: HorarioMarcadoData[],
): number[] {
    if (!barbeiro.inicio || !barbeiro.fim) {
        return [];
    }

    const doBarbeiro = horarios.filter(
        (h) => h.profissionalId === barbeiro.id && ocupa(h),
    );

    return faixas(
        paraMinutos(barbeiro.inicio),
        paraMinutos(barbeiro.fim),
    ).filter(
        (m) =>
            situacaoDaFaixa(barbeiro, m) === 'livre' &&
            !doBarbeiro.some((h) => sobrepoe(h, m, m + PASSO_MIN)),
    );
}
