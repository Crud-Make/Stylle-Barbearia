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

/**
 * Verde para o dia que bateu a meta, vermelho para o que ficou abaixo, cinza para o dia sem
 * movimento (domingo, feriado). Os tons são os de status, que se separam do fundo nos dois modos;
 * como verde e vermelho somem para quem tem daltonismo, todo gráfico que usa estas cores mostra o
 * número em cima da barra e diz a régua no rodapé.
 */
export const desempenho = {
    bateu: '#0ca30c',
    abaixo: '#d03b3b',
    parado: '#e6e4de',
} as const;

/**
 * Está no ritmo de bater a meta? Sim quando já bateu, ou quando o que falta por dia ainda cabe no
 * ritmo combinado. Sem meta, não há o que cobrar: conta como no ritmo.
 */
export function noRitmo(
    progresso: {
        faltam: number;
        metaDeHoje: number;
        metaPorDia: number;
    } | null,
): boolean {
    if (progresso === null) {
        return true;
    }

    return (
        progresso.faltam === 0 || progresso.metaDeHoje <= progresso.metaPorDia
    );
}

/** A cor de um dia contra a meta diária. Sem meta cadastrada, volta para o azul de sempre. */
export function corDoDia(
    valor: number,
    metaPorDia: number | null,
    ehOUltimo = false,
): string {
    if (valor <= 0) {
        return desempenho.parado;
    }

    if (metaPorDia === null || metaPorDia <= 0) {
        return ehOUltimo ? azul.forte : azul.claro;
    }

    return valor >= metaPorDia ? desempenho.bateu : desempenho.abaixo;
}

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

/**
 * Os últimos `quantos` dias terminando em `ate` ("2026-09-19"), do mais antigo ao mais novo.
 * Meio-dia em UTC para o fuso não empurrar a data para o dia anterior.
 */
export function ultimosDias(ate: string, quantos: number): string[] {
    const fim = new Date(`${ate}T12:00:00Z`);

    return Array.from({ length: quantos }, (_, passo) => {
        const dia = new Date(fim);
        dia.setUTCDate(fim.getUTCDate() - (quantos - 1 - passo));

        return dia.toISOString().slice(0, 10);
    });
}

/**
 * A série de um barbeiro nos últimos dias, completando com zero o dia em que ele não atendeu (o
 * banco só manda os dias com corte).
 */
export function diasDoBarbeiro(
    pontos: { profissionalId: string; data: string; atendimentos: number }[],
    profissionalId: string,
    ate: string,
    quantos = 7,
): { data: string; valor: number }[] {
    const dele = new Map(
        pontos
            .filter((ponto) => ponto.profissionalId === profissionalId)
            .map((ponto) => [ponto.data, ponto.atendimentos]),
    );

    return ultimosDias(ate, quantos).map((data) => ({
        data,
        valor: dele.get(data) ?? 0,
    }));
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
