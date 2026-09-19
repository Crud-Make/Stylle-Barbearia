import EscolhaDeCliente from '@/components/caixa/escolha-de-cliente';
import UsoDoCombo from '@/components/combos/uso-do-combo';
import type { useAtendimentoComCombo } from '@/hooks/use-atendimento-com-combo';
import type { OpcaoDeClienteData } from '@/types';

/** Cliente do atendimento e, se ele tiver combo ativo, a escolha de usar o combo. */
export default function ClienteECombo({
    clientes,
    estado,
    erro,
}: {
    clientes: OpcaoDeClienteData[];
    estado: ReturnType<typeof useAtendimentoComCombo>;
    erro?: string;
}) {
    return (
        <>
            <EscolhaDeCliente
                clientes={clientes}
                erro={erro}
                aoMudar={estado.setCliente}
            />
            {estado.combo !== null && (
                <UsoDoCombo
                    combo={estado.combo}
                    usar={estado.usarCombo}
                    aoMudar={estado.setUsarCombo}
                />
            )}
        </>
    );
}
