import { formasDePagamento } from '@/components/caixa/campos-do-atendimento';
import EscolhaEmBotoes from '@/components/caixa/escolha-em-botoes';
import ValorDoAtendimento from '@/components/caixa/valor-do-atendimento';
import type { useAtendimentoComCombo } from '@/hooks/use-atendimento-com-combo';

/** Valor cobrado, caixinha e a forma de pagamento (com combo, só do que sobrar a pagar). */
export default function PagamentoDoAtendimento({
    estado,
    erros,
}: {
    estado: ReturnType<typeof useAtendimentoComCombo>;
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <ValorDoAtendimento
                tabela={estado.tabela}
                valor={estado.valor}
                aoMudar={estado.setValorDigitado}
                erros={erros}
            />
            <EscolhaEmBotoes
                nome="forma_pagamento"
                rotulo={
                    estado.emUso === null
                        ? 'Forma de pagamento'
                        : 'Forma de pagamento do que sobrar (se sobrar)'
                }
                opcoes={formasDePagamento}
                erro={erros.forma_pagamento}
            />
        </>
    );
}
