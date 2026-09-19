import { useState } from 'react';
import { tabelaDoAtendimento } from '@/lib/combo';
import { centavosDoTexto, textoDeCentavos } from '@/lib/reais-digitados';
import type { OpcaoDeClienteData, OpcoesDeAtendimentoData } from '@/types';

/**
 * Estado do lançamento de atendimento: serviços, cliente e combo. O valor segue a tabela (com as
 * vantagens do combo, se em uso) até alguém digitar outro.
 */
export function useAtendimentoComCombo(opcoes: OpcoesDeAtendimentoData) {
    const [servicos, setServicos] = useState<string[]>([]);
    const [valorDigitado, setValorDigitado] = useState<string | null>(null);
    const [cliente, setCliente] = useState<OpcaoDeClienteData | null>(null);
    const [usarCombo, setUsarCombo] = useState(true);
    const combo = cliente?.combo ?? null;
    const emUso = usarCombo ? combo : null;
    const tabela = tabelaDoAtendimento(servicos, opcoes.servicos, emUso);
    const valor = valorDigitado ?? textoDeCentavos(tabela);

    return {
        servicos,
        setServicos,
        setValorDigitado,
        setCliente,
        combo,
        usarCombo,
        setUsarCombo,
        emUso,
        tabela,
        valor,
        cobrado: centavosDoTexto(valor),
    };
}
