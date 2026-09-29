import { Head } from '@inertiajs/react';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import AcertoDosBarbeiros from '@/components/financeiro/acerto-dos-barbeiros';
import FaturadoPorBarbeiro from '@/components/financeiro/faturado-por-barbeiro';
import FechamentoDoMes from '@/components/financeiro/fechamento-do-mes';
import FormasDoMes from '@/components/financeiro/formas-do-mes';
import RelatorioDoMes from '@/components/financeiro/relatorio-do-mes';
import ResumoDoMes from '@/components/financeiro/resumo-do-mes';
import SaidasPorCategoria from '@/components/financeiro/saidas-por-categoria';
import TrocarSenha from '@/components/financeiro/trocar-senha';
import Heading from '@/components/heading';
import SeletorDeMes from '@/components/seletor-de-mes';
import type {
    AcertoDoBarbeiroData,
    BarbeiroDoMesData,
    FinanceiroDoMesData,
} from '@/types';

/**
 * Financeiro do mês, do dia 1 ao último dia: primeiro o acerto de cada barbeiro (quanto recebe, em
 * barras), depois os números com a comparação do mês anterior, como pagaram, para onde foi o
 * dinheiro, o faturado por barbeiro, o fechamento e o relatório dia a dia.
 */
export default function Financeiro({
    financeiro,
    barbeiros,
    acertos,
}: {
    financeiro: FinanceiroDoMesData;
    barbeiros: BarbeiroDoMesData[];
    acertos: AcertoDoBarbeiroData[];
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
                    <div className="flex flex-wrap items-center gap-2">
                        <SeletorDeMes
                            mes={financeiro.mes}
                            url={(outro) =>
                                FinanceiroController.index.url({
                                    query: { mes: outro },
                                })
                            }
                        />
                        <TrocarSenha />
                    </div>
                </div>

                <AcertoDosBarbeiros acertos={acertos} />

                <ResumoDoMes financeiro={financeiro} />

                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <FormasDoMes
                        entradas={financeiro.entradasPorForma}
                        totalCentavos={financeiro.entradasCentavos}
                    />
                    <SaidasPorCategoria
                        saidas={financeiro.saidasPorCategoria}
                        comissoesCentavos={financeiro.comissoesCentavos}
                    />
                    <FaturadoPorBarbeiro barbeiros={barbeiros} />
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
