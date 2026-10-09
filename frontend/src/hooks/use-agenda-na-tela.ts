import { useState } from 'react';
import { useIsMobile } from '@/hooks/use-mobile';
import type { AgendaDoDiaData } from '@/types';

/**
 * O que a Agenda mostra e onde dá para marcar. soNaColuna é o barbeiro logado (ele marca só na
 * própria coluna); null para o dono e a atendente, que marcam em todas. No celular a grade mostra
 * um barbeiro por vez, começando pelo próprio.
 */
export function useAgendaNaTela(
    agenda: AgendaDoDiaData,
    podeMarcar: boolean,
    soNaColuna: string | null,
) {
    const celular = useIsMobile();
    const [escolhido, escolher] = useState<string | null>(
        soNaColuna ?? agenda.barbeiros[0]?.id ?? null,
    );
    const daQuemMarca =
        soNaColuna === null
            ? agenda
            : {
                  ...agenda,
                  barbeiros: agenda.barbeiros.filter(
                      (b) => b.id === soNaColuna,
                  ),
              };

    return {
        celular,
        escolhido,
        escolher,
        /** Agenda que os botões e o formulário de marcar usam. */
        daQuemMarca,
        soOBarbeiro: celular ? escolhido : null,
        podeMarcarNa: (barbeiroId: string) =>
            podeMarcar && (soNaColuna === null || soNaColuna === barbeiroId),
    };
}
