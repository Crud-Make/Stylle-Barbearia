import { formatarPercentual, nomesDePeriodo } from '@/lib/formato';
import type { RegraComissaoData } from '@/types';

/** "40%" para comissão fixa; "50%, 60% a partir de 30" para escalonada. */
export function resumoDaComissao(comissao: RegraComissaoData): string {
    return comissao.faixas
        .map((faixa) =>
            faixa.a_partir_de === 0
                ? formatarPercentual(faixa.percentual)
                : `${formatarPercentual(faixa.percentual)} a partir de ${faixa.a_partir_de}`,
        )
        .join(', ');
}

/** Período da regra em minúsculas, para ir entre parênteses: "semanal". */
export function periodoDaComissao(comissao: RegraComissaoData): string {
    return nomesDePeriodo[comissao.periodo].toLowerCase();
}
