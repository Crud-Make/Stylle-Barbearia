import { somarDias } from '@/lib/datas';
import type {
    AtendimentosNoDiaData,
    FaixaDeComissaoData,
    JanelaDoPainel,
} from '@/types';

/** Nome do período no seletor e nos títulos. */
export const nomesDaJanela: Record<JanelaDoPainel, string> = {
    dia: 'Dia',
    semana: 'Semana',
    mes: 'Mês',
};

/** Como se diz o período anterior na comparação. */
const anteriorDaJanela: Record<JanelaDoPainel, string> = {
    dia: 'ontem',
    semana: 'na semana passada',
    mes: 'no mês passado',
};

/** Como se diz o empate com o período anterior. */
const igualDaJanela: Record<JanelaDoPainel, string> = {
    dia: 'Igual a ontem',
    semana: 'Igual à semana passada',
    mes: 'Igual ao mês passado',
};

/**
 * Atendimentos contra o período anterior, cortado no mesmo ponto pelo servidor: "2 a mais que no mês
 * passado", "1 a menos que ontem", "Igual a ontem". Sem nada no período anterior, não compara.
 */
export function comparacao(
    atual: number,
    anterior: number,
    janela: JanelaDoPainel,
): string | null {
    if (anterior === 0) {
        return null;
    }

    const diferenca = atual - anterior;

    if (diferenca === 0) {
        return igualDaJanela[janela];
    }

    return `${Math.abs(diferenca)} a ${diferenca > 0 ? 'mais' : 'menos'} que ${anteriorDaJanela[janela]}`;
}

/** "8 atendimentos no mês → 50%" e o que falta para a próxima faixa. */
export function textosDaFaixa(faixa: FaixaDeComissaoData): {
    atual: string;
    proxima: string;
} {
    const periodo = faixa.periodo === 'mensal' ? 'no mês' : 'na semana';
    const atendimentos = `${faixa.atendimentos} ${faixa.atendimentos === 1 ? 'atendimento' : 'atendimentos'}`;

    return {
        atual: `${atendimentos} ${periodo} → ${porcento(faixa.percentual)}`,
        proxima:
            faixa.proximoPercentual === null || faixa.faltam === null
                ? 'Você está na faixa mais alta'
                : `Faltam ${faixa.faltam} para ${porcento(faixa.proximoPercentual)}`,
    };
}

/** "50.00" → "50%"; "62.50" → "62,5%". */
function porcento(percentual: string): string {
    return `${Number(percentual).toLocaleString('pt-BR', { maximumFractionDigits: 2 })}%`;
}

/**
 * Os dias do período, do início até o fim ou até hoje (o que vier antes), com zero onde não houve
 * atendimento: é o que o gráfico de barras mostra.
 */
export function diasDoPeriodo(
    inicio: string,
    fim: string,
    porDia: AtendimentosNoDiaData[],
    hoje: string,
): { data: string; valor: number }[] {
    const ultimo = fim < hoje ? fim : hoje;
    const contagem = new Map(porDia.map((d) => [d.data, d.atendimentos]));
    const dias: { data: string; valor: number }[] = [];

    for (let dia = inicio; dia <= ultimo; dia = somarDias(dia, 1)) {
        dias.push({ data: dia, valor: contagem.get(dia) ?? 0 });
    }

    return dias;
}

/**
 * Pontos de uma linha num gráfico SVG de `largura` × `altura`: x pelo dia (1 a `dias`), y pelo valor
 * na escala de `menor` a `maior`. Escala sem variação desenha a linha no meio.
 */
export function pontosDaLinha(
    valores: number[],
    dias: number,
    escala: { menor: number; maior: number },
    largura: number,
    altura: number,
): string {
    const faixa = escala.maior - escala.menor;

    return valores
        .map((valor, indice) => {
            const x = dias <= 1 ? 0 : (indice / (dias - 1)) * largura;
            const y =
                faixa === 0
                    ? altura / 2
                    : altura - ((valor - escala.menor) / faixa) * altura;

            return `${Math.round(x * 10) / 10},${Math.round(y * 10) / 10}`;
        })
        .join(' ');
}
