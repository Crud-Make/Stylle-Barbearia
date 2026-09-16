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
import RegistrarAtendimento from '@/components/caixa/registrar-atendimento';
import type {
    CaixaDoDiaData,
    OpcoesDeAtendimentoData,
    ProfissionalDoValeData,
} from '@/types';

/** Caixa de hoje: abertura com fundo de troco, entradas e saídas do dia e fechamento com conferência. */
export default function Caixa({
    caixa,
    podeOperar,
    profissionais,
    opcoesDeAtendimento,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    profissionais: ProfissionalDoValeData[];
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
}) {
    const situacao = caixa.caixa;

    return (
        <>
            <Head title="Caixa" />

            <div className="flex flex-col gap-6 p-4">
                <CabecalhoDoCaixa
                    caixa={caixa}
                    podeOperar={podeOperar}
                    profissionais={profissionais}
                />

                {situacao === null ? (
                    <AbrirCaixa podeOperar={podeOperar} />
                ) : (
                    <>
                        <ResumoDoDia caixa={caixa} />
                        {!situacao.fechado && opcoesDeAtendimento !== null && (
                            <RegistrarAtendimento
                                caixaId={situacao.id}
                                opcoes={opcoesDeAtendimento}
                            />
                        )}
                        <AtendimentosDeHoje
                            atendimentos={caixa.atendimentosDeHoje}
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
