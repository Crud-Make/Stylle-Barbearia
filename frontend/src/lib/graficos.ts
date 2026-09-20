/**
 * Contas dos gráficos do painel: altura de barra, tom do mapa de horários e os rótulos.
 * Paleta conferida para daltonismo (contraste e separação de matiz), por isso as cores das
 * formas de pagamento são fixas e nesta ordem — nunca geradas.
 */

/** Azul do gráfico: o dia de hoje, os dias passados, o dia parado e a trilha de fundo. */
export const azul = {
    forte: '#2a78d6',
    claro: '#b7d3f6',
    vazio: '#e6e4de',
} as const;

/** Uma cor por forma de pagamento, na ordem validada. "combo" é corte do clube, sem dinheiro. */
export const corDaForma: Record<string, string> = {
    pix: '#2a78d6',
    dinheiro: '#eb6834',
    cartao: '#1baf7a',
    combo: '#eda100',
};

export const nomeDaForma: Record<string, string> = {
    pix: 'Pix',
    dinheiro: 'Dinheiro',
    cartao: 'Cartão',
    combo: 'Combo',
};

/** Tons do mapa de horários, do mais vazio ao mais cheio (mesma matiz, escurecendo). */
export const tonsDoMapa = [
    '#f2f6fd',
    '#cde2fb',
    '#9ec5f4',
    '#5598e7',
    '#256abf',
] as const;

/**
 * Altura da barra em pixels. O dia parado vira um risco de 3 px, para ficar visível como zero em
 * vez de sumir; sem nenhum corte no período, todas ficam no risco.
 */
export function alturaDaBarra(
    valor: number,
    maior: number,
    altura: number,
): number {
    if (valor <= 0 || maior <= 0) {
        return 3;
    }

    return Math.max(3, Math.round((valor / maior) * altura));
}

/** Índice do tom, de 0 a 4, pelo quanto a faixa se aproxima da mais cheia. */
export function tomDoMapa(valor: number, maior: number): number {
    if (valor <= 0 || maior <= 0) {
        return 0;
    }

    return Math.min(tonsDoMapa.length - 1, Math.floor((valor / maior) * 5));
}

/** Percentual de uma parte no total, já como largura CSS. Total zero devolve 0%. */
export function larguraDaParte(parte: number, total: number): string {
    return total <= 0 ? '0%' : `${(parte / total) * 100}%`;
}

/** "2026-09-19" → "19/09". */
export function diaEMes(data: string): string {
    const [, mes, dia] = data.split('-');

    return `${dia}/${mes}`;
}

/** Dias da semana do Postgres (1 = segunda) na ordem em que a barbearia abre. */
export const diasDaSemana = [
    { iso: 1, nome: 'seg' },
    { iso: 2, nome: 'ter' },
    { iso: 3, nome: 'qua' },
    { iso: 4, nome: 'qui' },
    { iso: 5, nome: 'sex' },
    { iso: 6, nome: 'sáb' },
    { iso: 7, nome: 'dom' },
] as const;

/** Faixas de duas horas mostradas no mapa, das 8h às 20h. */
export const faixasDoMapa = [8, 10, 12, 14, 16, 18, 20] as const;

/** "8" → "8h", para o cabeçalho estreito da coluna. */
export function rotuloDaFaixa(hora: number): string {
    return `${hora}h`;
}

/** "8" → "8h às 10h": a faixa inteira, para o balão não deixar dúvida do que está contando. */
export function faixaPorExtenso(hora: number): string {
    return `${hora}h às ${hora + 2}h`;
}
