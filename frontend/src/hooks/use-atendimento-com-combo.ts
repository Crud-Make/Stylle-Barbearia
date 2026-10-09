import { useState } from 'react';
import { tabelaDoAtendimento, valorSugerido } from '@/lib/combo';
import { centavosDoTexto } from '@/lib/reais-digitados';
import type { OpcaoDeClienteData, OpcoesDeAtendimentoData } from '@/types';

/**
 * Estado do lançamento de atendimento: serviços, cliente, combo e o botão de pagamento escolhido.
 * O combo (plano) do cliente só é usado quando o pagamento é "plano", que já vem escolhido ao
 * escolher um cliente VIP (com plano ativo); dá para trocar. O valor segue a tabela (com o que sai
 * pelo plano, se em uso) até alguém digitar outro.
 */
export function useAtendimentoComCombo(opcoes: OpcoesDeAtendimentoData) {
    const [servicos, setServicos] = useState<string[]>([]);
    const [valorDigitado, setValorDigitado] = useState<string | null>(null);
    const [cliente, setCliente] = useState<OpcaoDeClienteData | null>(null);
    const [pagamento, setPagamento] = useState('');
    const combo = cliente?.combo ?? null;
    const emUso = pagamento === 'plano' ? combo : null;
    const tabela = tabelaDoAtendimento(servicos, opcoes.servicos, emUso);
    const valor =
        valorDigitado ??
        valorSugerido(tabela, emUso !== null && servicos.length > 0);

    function escolherCliente(novo: OpcaoDeClienteData | null) {
        setCliente(novo);

        if (novo?.combo) {
            setPagamento('plano');
        } else if (pagamento === 'plano') {
            setPagamento('');
        }
    }

    return {
        servicos,
        setServicos,
        setValorDigitado,
        cliente,
        setCliente: escolherCliente,
        combo,
        pagamento,
        setPagamento,
        emUso,
        tabela,
        valor,
        cobrado: centavosDoTexto(valor),
    };
}
