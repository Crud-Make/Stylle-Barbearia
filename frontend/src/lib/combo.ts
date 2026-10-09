import { textoDeCentavos } from '@/lib/reais-digitados';
import type { ComboDoClienteData, OpcaoDeServicoData } from '@/types';

/** Serviço que o Clube de Vantagens dá de graça uma vez por combo. */
const SOBRANCELHA = 'sobrancelha';

/**
 * Quanto o cliente paga na hora pelos serviços escolhidos (o que sai pelo plano já foi pago na
 * venda dele). Com o combo em uso: o primeiro serviço que ele cobre sai pelo plano, a sobrancelha
 * de graça (se ainda não usada no combo) e os extras pela metade. Com o plano mensal: cada serviço
 * com saldo sai pelo plano e o resto é cobrado pela tabela. Sem plano, a soma da tabela.
 */
export function tabelaDoAtendimento(
    escolhidos: string[],
    servicos: OpcaoDeServicoData[],
    combo: ComboDoClienteData | null,
): number {
    const doAtendimento = escolhidos
        .map((id) => servicos.find((s) => s.id === id))
        .filter((s): s is OpcaoDeServicoData => s !== undefined);

    if (combo === null) {
        return doAtendimento.reduce((soma, s) => soma + s.precoCentavos, 0);
    }

    if (combo.mensal) {
        return doAtendimento
            .filter((s) => !combo.servicoIds.includes(s.id))
            .reduce((soma, s) => soma + s.precoCentavos, 0);
    }

    const coberto = doAtendimento.find((s) => combo.servicoIds.includes(s.id));

    return doAtendimento.reduce((soma, s) => {
        if (
            s === coberto ||
            (combo.sobrancelhaDisponivel &&
                s.nome.toLowerCase() === SOBRANCELHA)
        ) {
            return soma;
        }

        return (
            soma +
            (s.categoria === 'extra'
                ? Math.round(s.precoCentavos / 2)
                : s.precoCentavos)
        );
    }, 0);
}

/**
 * Valor sugerido no lançamento: a soma da tabela. Pelo plano, com tudo coberto, "0,00" (e não o
 * campo vazio, que o servidor recusa com "O campo valor é obrigatório.").
 */
export function valorSugerido(tabela: number, peloPlano: boolean): string {
    return peloPlano && tabela === 0 ? '0,00' : textoDeCentavos(tabela);
}

/** Valor do atendimento na lista: o cobrado à parte mais a parte do plano (R$ 25 no Master). */
export function valorComPlano(atendimento: {
    valorCentavos: number;
    planoCentavos: number;
}): number {
    return atendimento.valorCentavos + atendimento.planoCentavos;
}
