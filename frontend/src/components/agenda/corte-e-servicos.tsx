import { useState } from 'react';
import EscolhaDeServicos from '@/components/agenda/escolha-de-servicos';
import CampoDoCorte from '@/components/cardapio/campo-do-corte';
import type { AgendaDoDiaData } from '@/types';

/** Corte do cardápio e serviços da marcação: escolher o corte já marca o serviço que ele cobra. */
export default function CorteEServicos({
    agenda,
    erros,
}: {
    agenda: AgendaDoDiaData;
    erros: Record<string, string | undefined>;
}) {
    const [servicos, setServicos] = useState<string[]>([]);

    return (
        <>
            <CampoDoCorte
                cortes={agenda.cortes}
                aoEscolher={(corte) =>
                    corte &&
                    setServicos((atual) =>
                        atual.includes(corte.servicoId)
                            ? atual
                            : [...atual, corte.servicoId],
                    )
                }
                erro={erros.estilo_de_corte_id}
            />
            <EscolhaDeServicos
                servicos={agenda.servicos}
                escolhidos={servicos}
                setEscolhidos={setServicos}
                erro={erros.servicos ?? erros['servicos.0']}
            />
        </>
    );
}
