import {
    formatarDinheiro,
    formatarPercentual,
    nomesDePeriodo,
} from '@/lib/formato';
import type { ProfissionalData, RegraComissaoData } from '@/types';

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

/**
 * Como cada um ganha, em frases curtas para a Equipe: "50% dos serviços (mensal)" e/ou
 * "Salário fixo de R$ 600,00 por mês". Vazio: não ganha comissão nem salário (o salário só chega
 * para o dono).
 */
export function comoGanha(profissional: ProfissionalData): string[] {
    const formas: string[] = [];

    if (profissional.comissao !== null) {
        formas.push(
            `${resumoDaComissao(profissional.comissao)} dos serviços (${periodoDaComissao(profissional.comissao)})`,
        );
    }

    if (profissional.salario_fixo !== null) {
        formas.push(
            `Salário fixo de ${formatarDinheiro(profissional.salario_fixo)} por mês`,
        );
    }

    return formas;
}
