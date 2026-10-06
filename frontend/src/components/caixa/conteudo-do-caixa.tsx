import AtendimentosDeHoje from '@/components/caixa/atendimentos-de-hoje';
import EntradasDoDia from '@/components/caixa/entradas-do-dia';
import FechamentoDoCaixa from '@/components/caixa/fechamento-do-caixa';
import GraficosDoCaixa from '@/components/caixa/graficos-do-caixa';
import ResumoDoDia from '@/components/caixa/resumo-do-dia';
import SaidasDoDia from '@/components/caixa/saidas-do-dia';
import SecaoDoCaixa from '@/components/caixa/secao-do-caixa';
import type {
    CaixaDoDiaData,
    GraficosDoCaixaData,
    OpcoesDeAtendimentoData,
    SituacaoDoCaixaData,
} from '@/types';

/** "12 atendimentos · 2 de plano" para o cabeçalho das entradas. */
function atendimentosDoDia(caixa: CaixaDoDiaData): string {
    const dePlano =
        caixa.atendimentosDePlano > 0
            ? ` · ${caixa.atendimentosDePlano} de plano`
            : '';

    return `${caixa.atendimentos} atendimentos${dePlano}`;
}

/**
 * O caixa aberto (ou fechado) do dia: os números, os gráficos, a lista de atendimentos, as
 * saídas, as entradas por forma e o fechamento, cada parte no seu cartão.
 */
export default function ConteudoDoCaixa({
    caixa,
    situacao,
    graficos,
    podeOperar,
    opcoesDeAtendimento,
}: {
    caixa: CaixaDoDiaData;
    situacao: SituacaoDoCaixaData;
    graficos: GraficosDoCaixaData;
    podeOperar: boolean;
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
}) {
    return (
        <>
            <ResumoDoDia caixa={caixa} infantis={graficos.infantis} />
            <GraficosDoCaixa caixa={caixa} graficos={graficos} />
            <SecaoDoCaixa>
                <AtendimentosDeHoje
                    atendimentos={caixa.atendimentosDeHoje}
                    edicao={
                        podeOperar &&
                        !situacao.fechado &&
                        opcoesDeAtendimento !== null
                            ? {
                                  caixaId: situacao.id,
                                  opcoes: opcoesDeAtendimento,
                              }
                            : null
                    }
                />
            </SecaoDoCaixa>
            <div className="grid gap-4 lg:grid-cols-2">
                <SecaoDoCaixa>
                    <SaidasDoDia caixa={caixa} />
                </SecaoDoCaixa>
                <SecaoDoCaixa>
                    <EntradasDoDia
                        entradas={caixa.entradas}
                        totalCentavos={caixa.totalCentavos}
                        detalhe={atendimentosDoDia(caixa)}
                        fiadoCentavos={caixa.fiadoCentavos}
                        planoCentavos={caixa.planoCentavos}
                    />
                </SecaoDoCaixa>
            </div>
            <FechamentoDoCaixa
                caixa={caixa}
                situacao={situacao}
                podeOperar={podeOperar}
            />
        </>
    );
}
