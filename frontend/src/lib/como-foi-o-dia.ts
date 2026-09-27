import type { ComoFoiODiaData } from '@/types';

/** Dias da semana como extract(dow): 0 = domingo. Sábado e domingo são masculinos; os "-feira", femininos. */
const DIAS = [
    'domingo',
    'segunda',
    'terça',
    'quarta',
    'quinta',
    'sexta',
    'sábado',
] as const;

/** "2026-09-26" → "sábado"; lê a data sem fuso, como veio do servidor. */
export function diaDaSemana(iso: string): string {
    const [ano, mes, dia] = iso.split('-').map(Number);

    return DIAS[new Date(ano, mes - 1, dia).getDay()];
}

function ehMasculino(nome: string): boolean {
    return nome === 'sábado' || nome === 'domingo';
}

/** "no sábado passado" / "na segunda passada". */
function noMesmoDiaPassado(nome: string): string {
    return ehMasculino(nome) ? `no ${nome} passado` : `na ${nome} passada`;
}

/** "1 a mais que no sábado passado", "5 a menos que na segunda passada", "Igual ao sábado passado". */
export function contraASemanaPassada(
    diferenca: number | null,
    iso: string,
): string | null {
    if (diferenca === null) {
        return null;
    }

    const nome = diaDaSemana(iso);

    if (diferenca === 0) {
        return ehMasculino(nome)
            ? `Igual ao ${nome} passado`
            : `Igual à ${nome} passada`;
    }

    const lado = diferenca > 0 ? 'a mais' : 'a menos';

    return `${Math.abs(diferenca)} ${lado} que ${noMesmoDiaPassado(nome)}`;
}

/** "🏆 Melhor dia do mês" ou "🔥 Melhor sábado do mês". */
export function recordeDoDia(dia: ComoFoiODiaData): string | null {
    if (dia.recorde === 'mes') {
        return '🏆 Melhor dia do mês';
    }

    return dia.recorde === 'dia_da_semana'
        ? `🔥 Melhor ${diaDaSemana(dia.data)} do mês`
        : null;
}

/** "Faltam 176 para a meta: 124 de 300" ou "🎉 Meta batida: 312 de 300"; sem meta, nada. */
export function situacaoDaMeta(dia: ComoFoiODiaData): string | null {
    if (dia.meta === null) {
        return null;
    }

    const placar = `${dia.realizadosNaMeta} de ${dia.meta}`;

    return dia.realizadosNaMeta >= dia.meta
        ? `🎉 Meta batida: ${placar}`
        : `Faltam ${dia.meta - dia.realizadosNaMeta} para a meta: ${placar}`;
}

/** A partir de 2 dias: "🔥 3 dias seguidos no ritmo da meta". */
export function sequenciaDoDia(sequencia: number): string | null {
    return sequencia >= 2
        ? `🔥 ${sequencia} dias seguidos no ritmo da meta`
        : null;
}
