import { Head } from '@inertiajs/react';
import CaixaController from '@/actions/App/Http/Controllers/Caixa/CaixaController';
import AbrirCaixa from '@/components/caixa/abrir-caixa';
import AtendimentosDeHoje from '@/components/caixa/atendimentos-de-hoje';
import ConferenciaDoDinheiro from '@/components/caixa/conferencia-do-dinheiro';
import EntradasDoDia from '@/components/caixa/entradas-do-dia';
import FecharCaixa from '@/components/caixa/fechar-caixa';
import RegistrarAtendimento from '@/components/caixa/registrar-atendimento';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { formatarDataPorExtenso } from '@/lib/formato';
import type { CaixaDoDiaData, OpcoesDeAtendimentoData } from '@/types';

/** Caixa de hoje: abertura com fundo de troco, entradas do dia e fechamento com conferência. */
export default function Caixa({
    caixa,
    podeOperar,
    opcoesDeAtendimento,
}: {
    caixa: CaixaDoDiaData;
    podeOperar: boolean;
    opcoesDeAtendimento: OpcoesDeAtendimentoData | null;
}) {
    const situacao = caixa.caixa;

    return (
        <>
            <Head title="Caixa" />

            <div className="flex flex-col gap-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
                    <Heading
                        title="Caixa"
                        description={formatarDataPorExtenso(caixa.data)}
                    />
                    {situacao !== null && (
                        <div className="flex flex-col items-end gap-1 text-sm">
                            <Badge
                                variant={
                                    situacao.fechado ? 'outline' : 'secondary'
                                }
                            >
                                {situacao.fechado ? 'Fechado' : 'Aberto'}
                            </Badge>
                            <span className="text-muted-foreground">
                                Aberto por {situacao.abertoPor} às{' '}
                                {situacao.abertoAs}
                                {situacao.fechado &&
                                    ` · fechado por ${situacao.fechadoPor} às ${situacao.fechadoAs}`}
                            </span>
                        </div>
                    )}
                </div>

                {situacao === null ? (
                    <AbrirCaixa podeOperar={podeOperar} />
                ) : (
                    <>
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
