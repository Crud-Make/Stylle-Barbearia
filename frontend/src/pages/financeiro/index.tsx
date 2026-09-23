import { Head } from '@inertiajs/react';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import EntradasDoDia from '@/components/caixa/entradas-do-dia';
import EntradasPorDia from '@/components/financeiro/entradas-por-dia';
import FechamentoDoMes from '@/components/financeiro/fechamento-do-mes';
import RelatorioDoMes from '@/components/financeiro/relatorio-do-mes';
import ResumoDoMes from '@/components/financeiro/resumo-do-mes';
import Heading from '@/components/heading';
import SeletorDeMes from '@/components/seletor-de-mes';
import type { FinanceiroDoMesData } from '@/types';

/** Financeiro do mês, do dia 1 ao último dia: resumo, entradas por forma e por dia, relatório dia a dia e fechamento. */
export default function Financeiro({
    financeiro,
}: {
    financeiro: FinanceiroDoMesData;
}) {
    return (
        <>
            <Head title="💼 Financeiro" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
                    <Heading
                        title="💼 Financeiro"
                        description="A contabilidade do mês começa todo dia 1, com as contas dos caixas de cada dia."
                    />
                    <SeletorDeMes
                        mes={financeiro.mes}
                        url={(outro) =>
                            FinanceiroController.index.url({
                                query: { mes: outro },
                            })
                        }
                    />
                </div>

                <ResumoDoMes financeiro={financeiro} />

                <div className="grid gap-4 lg:grid-cols-2">
                    <EntradasPorDia dias={financeiro.dias} />
                    <EntradasDoDia
                        titulo="💵 Entradas do mês"
                        rotuloDoTotal="Total do mês"
                        entradas={financeiro.entradasPorForma}
                        totalCentavos={financeiro.entradasCentavos}
                        detalhe={`${financeiro.atendimentos} atendimentos`}
                    />
                </div>

                <FechamentoDoMes financeiro={financeiro} />

                <RelatorioDoMes financeiro={financeiro} />
            </div>
        </>
    );
}

Financeiro.layout = {
    breadcrumbs: [{ title: 'Financeiro', href: FinanceiroController.index() }],
};
