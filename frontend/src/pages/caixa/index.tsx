import { Head } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import AbrirCaixa from '@/components/caixa/abrir-caixa';
import CabecalhoDoCaixa from '@/components/caixa/cabecalho-do-caixa';
import ComoFoiODia from '@/components/caixa/como-foi-o-dia';
import ConteudoDoCaixa from '@/components/caixa/conteudo-do-caixa';
import DiaDoCaixa from '@/components/caixa/dia-do-caixa';
import type {
    BebidaDoExpositorData,
    CaixaDoDiaData,
    ComboData,
    ComoFoiODiaData,
    GraficosDoCaixaData,
    OpcoesDaLojaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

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
    graficos,
    comoFoiODia,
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
    graficos: GraficosDoCaixaData;
    comoFoiODia: ComoFoiODiaData | null;
}) {
    const situacao = caixa.caixa;

    return (
        <>
            <Head title="Caixa" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                {podeEscolherDia && (
                    <DiaDoCaixa data={caixa.data} ehHoje={ehHoje} />
                )}
                {comoFoiODia !== null && <ComoFoiODia dia={comoFoiODia} />}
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
                    <ConteudoDoCaixa
                        caixa={caixa}
                        situacao={situacao}
                        graficos={graficos}
                        podeOperar={podeOperar}
                        opcoesDeAtendimento={opcoesDeAtendimento}
                    />
                )}
            </div>
        </>
    );
}

Caixa.layout = {
    breadcrumbs: [{ title: 'Caixa', href: CaixaController.index() }],
};
