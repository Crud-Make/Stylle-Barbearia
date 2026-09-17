import EscolhaDeServicos from '@/components/caixa/escolha-de-servicos';
import CampoDoCorte from '@/components/cardapio/campo-do-corte';
import type { OpcoesDeAtendimentoData } from '@/types';

/** Corte do cardápio e serviços feitos: escolher o corte já marca o serviço que ele cobra. */
export default function CorteEServicos({
    opcoes,
    escolhidos,
    aoMudar,
    erros,
}: {
    opcoes: OpcoesDeAtendimentoData;
    escolhidos: string[];
    aoMudar: (ids: string[]) => void;
    erros: Record<string, string | undefined>;
}) {
    return (
        <>
            <CampoDoCorte
                cortes={opcoes.cortes}
                aoEscolher={(corte) =>
                    corte &&
                    !escolhidos.includes(corte.servicoId) &&
                    aoMudar([...escolhidos, corte.servicoId])
                }
                erro={erros.estilo_de_corte_id}
            />
            <EscolhaDeServicos
                servicos={opcoes.servicos}
                escolhidos={escolhidos}
                aoMudar={aoMudar}
                erro={erros.servicos ?? erros['servicos.0']}
            />
        </>
    );
}
