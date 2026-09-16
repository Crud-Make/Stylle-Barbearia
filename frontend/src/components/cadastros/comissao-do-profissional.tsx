import { useState } from 'react';
import CaixaDeMarcacao from '@/components/cadastros/caixa-de-marcacao';
import CampoDeSelecao from '@/components/cadastros/campo-de-selecao';
import FaixasDeComissao from '@/components/cadastros/faixas-de-comissao';
import { nomesDePeriodo } from '@/lib/formato';
import { periodos } from '@/schemas/cadastros/profissional';
import type { RegraComissaoData } from '@/types';

/**
 * Regra de comissão sobre serviços. Desmarcada, período e faixas somem do formulário e o
 * servidor remove a regra.
 */
export default function ComissaoDoProfissional({
    comissao,
    erros,
}: {
    comissao: RegraComissaoData | null;
    erros: Record<string, string | undefined>;
}) {
    const [recebeComissao, setRecebeComissao] = useState(comissao !== null);

    return (
        <fieldset className="flex flex-col gap-4 rounded-xl border p-4">
            <CaixaDeMarcacao
                id="recebe_comissao"
                rotulo="Recebe comissão sobre serviços"
                marcada={recebeComissao}
                aoMudar={setRecebeComissao}
            />

            {recebeComissao && (
                <>
                    <CampoDeSelecao
                        id="periodo"
                        rotulo="Apuração"
                        dica="Os atendimentos são contados por semana ou por mês para achar a faixa."
                        erro={erros.periodo}
                        opcoes={periodos}
                        nomes={nomesDePeriodo}
                        valorInicial={comissao?.periodo ?? 'semanal'}
                    />

                    <FaixasDeComissao
                        salvas={comissao?.faixas ?? null}
                        erros={erros}
                    />
                </>
            )}
        </fieldset>
    );
}
