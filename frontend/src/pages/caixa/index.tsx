import { Head } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import AbrirCaixa from '@/components/caixa/abrir-caixa';
import CabecalhoDoCaixa from '@/components/caixa/cabecalho-do-caixa';
import ConferenciaDoDinheiro from '@/components/caixa/conferencia-do-dinheiro';
import EntradasDoDia from '@/components/caixa/entradas-do-dia';
import FecharCaixa from '@/components/caixa/fechar-caixa';
import ResumoDoDia from '@/components/caixa/resumo-do-dia';
import SaidasDoDia from '@/components/caixa/saidas-do-dia';
import AtendimentosDeHoje from '@/components/caixa/atendimentos-de-hoje';
import type {
    BebidaDoExpositorData,
    CaixaDoDiaData,
    OpcoesDaLojaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

/** Caixa de hoje: abertura com fundo de troco, entradas e saídas do dia e fechamento com conferência. */
export default function Caixa({
    caixa,
    podeOperar,
    profissionais,
    opcoesDeAtendimento,
    bebidas,
    loja,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
    bebidas: BebidaDoExpositorData[] | null;
    loja: OpcoesDaLojaData | null;
}) {
    const situacao = caixa.caixa;

    return (
        <>
            <Head title="Caixa" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <CabecalhoDoCaixa
                    caixa={caixa}
                    podeOperar={podeOperar}
                    profissionais={profissionais}
                    opcoesDeAtendimento={opcoesDeAtendimento}
                    bebidas={bebidas}
                    loja={loja}
                />

                {situacao === null ? (
                    <AbrirCaixa podeOperar={podeOperar} />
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
                        <EntradasDoDia caixa={caixa} />
                        <SaidasDoDia caixa={caixa} />
                        <div className="grid gap-4 lg:grid-cols-2">
                            <ConferenciaDoDinheiro
                                caixa={caixa}
                                situacao={situacao}
                            />
                            {!situacao.fechado && podeOperar && (
                                <FecharCaixa caixaId={situacao.id} />
                            )}
                            {situacao.fechado &&
                                situacao.observacaoFechamento !== null && (
                                    <div className="bg-card rounded-xl border p-6 text-sm shadow-sm">
                                        <h3 className="mb-2 font-semibold">
                                            Observação do fechamento
                                        </h3>
                                        <p className="text-muted-foreground">
                                            {situacao.observacaoFechamento}
                                        </p>
                                    </div>
                                )}
                        </div>
                    </>
                )}
            </div>
        </>
    );
}

Caixa.layout = {
    breadcrumbs: [{ title: 'Caixa', href: CaixaController.index() }],
};
