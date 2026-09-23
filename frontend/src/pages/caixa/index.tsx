import { Head } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import AbrirCaixa from '@/components/caixa/abrir-caixa';
import CabecalhoDoCaixa from '@/components/caixa/cabecalho-do-caixa';
import DiaDoCaixa from '@/components/caixa/dia-do-caixa';
import EntradasDoDia from '@/components/caixa/entradas-do-dia';
import FechamentoDoCaixa from '@/components/caixa/fechamento-do-caixa';
import ResumoDoDia from '@/components/caixa/resumo-do-dia';
import SaidasDoDia from '@/components/caixa/saidas-do-dia';
import AtendimentosDeHoje from '@/components/caixa/atendimentos-de-hoje';
import type {
    BebidaDoExpositorData,
    CaixaDoDiaData,
    ComboData,
    OpcoesDaLojaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

/** "12 atendimentos · 2 de plano" para o cabeçalho das entradas. */
function atendimentosDoDia(caixa: CaixaDoDiaData): string {
    const dePlano =
        caixa.atendimentosDePlano > 0
            ? ` · ${caixa.atendimentosDePlano} de plano`
            : '';

    return `${caixa.atendimentos} atendimentos${dePlano}`;
}

/** Caixa do dia (hoje; o dono escolhe um dia passado do mês): abertura com fundo de troco, entradas e saídas do dia e fechamento com conferência. */
export default function Caixa({
    caixa,
    podeOperar,
    profissionais,
    opcoesDeAtendimento,
    bebidas,
    loja,
    ehHoje,
    podeEscolherDia,
    combos,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
    bebidas: BebidaDoExpositorData[] | null;
    loja: OpcoesDaLojaData | null;
    ehHoje: boolean;
    podeEscolherDia: boolean;
    combos: ComboData[] | null;
}) {
    const situacao = caixa.caixa;

    return (
        <>
            <Head title="Caixa" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                {podeEscolherDia && (
                    <DiaDoCaixa data={caixa.data} ehHoje={ehHoje} />
                )}
                <CabecalhoDoCaixa
                    caixa={caixa}
                    podeOperar={podeOperar}
                    profissionais={profissionais}
                    opcoesDeAtendimento={opcoesDeAtendimento}
                    bebidas={bebidas}
                    loja={loja}
                    combos={combos}
                />

                {situacao === null ? (
                    <AbrirCaixa
                        podeOperar={podeOperar}
                        data={caixa.data}
                        ehHoje={ehHoje}
                    />
                ) : (
                    <>
                        <ResumoDoDia caixa={caixa} />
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
                        <EntradasDoDia
                            entradas={caixa.entradas}
                            totalCentavos={caixa.totalCentavos}
                            detalhe={atendimentosDoDia(caixa)}
                        />
                        <SaidasDoDia caixa={caixa} />
                        <FechamentoDoCaixa
                            caixa={caixa}
                            situacao={situacao}
                            podeOperar={podeOperar}
                        />
                    </>
                )}
            </div>
        </>
    );
}

Caixa.layout = {
    breadcrumbs: [{ title: 'Caixa', href: CaixaController.index() }],
};
