import type { AcertoDoBarbeiroData } from '@/types';

/**
 * As partes do que cada um ganha no mês, na ordem e nas cores da paleta categórica conferida para
 * daltonismo (roxo, azul, laranja, verde; o tom escuro é o mesmo passo para o fundo escuro). Os
 * vales não são parte: são desconto, e aparecem em texto.
 */
export const PARTES_DO_ACERTO = [
    {
        chave: 'salarioCentavos',
        nome: 'Salário fixo',
        cor: 'bg-[#7c5cd6] dark:bg-[#8e70e0]',
    },
    {
        chave: 'comissaoServicosCentavos',
        nome: 'Comissão dos cortes',
        cor: 'bg-[#2a78d6] dark:bg-[#3987e5]',
    },
    {
        chave: 'comissaoProdutosCentavos',
        nome: 'Comissão dos produtos',
        cor: 'bg-[#eb6834] dark:bg-[#d95926]',
    },
    {
        chave: 'caixinhaCentavos',
        nome: 'Caixinha',
        cor: 'bg-[#1baf7a] dark:bg-[#199e70]',
    },
] as const;

/** Quanto ganhou antes dos vales: salário + cortes + produtos + caixinha. */
export function ganhoBruto(acerto: AcertoDoBarbeiroData): number {
    return PARTES_DO_ACERTO.reduce(
        (soma, parte) => soma + acerto[parte.chave],
        0,
    );
}

/** A régua comum das barras: o maior ganho bruto do mês (0 se ninguém ganhou nada). */
export function reguaDoAcerto(acertos: AcertoDoBarbeiroData[]): number {
    return Math.max(0, ...acertos.map(ganhoBruto));
}

/** Os barbeiros do que mais recebe para o que menos recebe. */
export function ordenarPorRecebe(
    acertos: AcertoDoBarbeiroData[],
): AcertoDoBarbeiroData[] {
    return [...acertos].sort((a, b) => b.aReceberCentavos - a.aReceberCentavos);
}
