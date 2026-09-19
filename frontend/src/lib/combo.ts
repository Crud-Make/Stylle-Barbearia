import type { ComboDoClienteData, OpcaoDeServicoData } from '@/types';

/** Serviço que o Clube de Vantagens dá de graça uma vez por combo. */
const SOBRANCELHA = 'sobrancelha';

/**
 * Preço de tabela sugerido para os serviços escolhidos. Com o combo em uso: o primeiro serviço que
 * ele cobre sai de graça, a sobrancelha também (se ainda não usada no combo) e os extras pela
 * metade. Sem combo, a soma da tabela.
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
