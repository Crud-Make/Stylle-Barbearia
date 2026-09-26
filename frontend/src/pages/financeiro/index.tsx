import { Head } from '@inertiajs/react';
import FinanceiroController from '@/actions/App/Http/Controllers/Financeiro/FinanceiroController';
import AcertoDosBarbeiros from '@/components/financeiro/acerto-dos-barbeiros';
import EntrouESaiu from '@/components/financeiro/entrou-e-saiu';
import FaturadoPorBarbeiro from '@/components/financeiro/faturado-por-barbeiro';
import FechamentoDoMes from '@/components/financeiro/fechamento-do-mes';
import FormasDoMes from '@/components/financeiro/formas-do-mes';
import LucroPorDia from '@/components/financeiro/lucro-por-dia';
import RelatorioDoMes from '@/components/financeiro/relatorio-do-mes';
import ResumoDoMes from '@/components/financeiro/resumo-do-mes';
import SaidasPorCategoria from '@/components/financeiro/saidas-por-categoria';
import Heading from '@/components/heading';
import SeletorDeMes from '@/components/seletor-de-mes';
import type {
    AcertoDoBarbeiroData,
    BarbeiroDoMesData,
    FinanceiroDoMesData,
} from '@/types';

/**
 * Financeiro do mês, do dia 1 ao último dia: os números com a comparação do mês anterior, entrou ×
 * saiu e lucro por dia (verde e vermelho), como pagaram, para onde foi o dinheiro, o faturado por
 * barbeiro, o acerto de cada um (quanto recebe), o fechamento e o relatório dia a dia.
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
                    <EntrouESaiu dias={financeiro.dias} />
                    <LucroPorDia dias={financeiro.dias} />
                </div>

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

                <AcertoDosBarbeiros acertos={acertos} />

                <FechamentoDoMes financeiro={financeiro} />

                <RelatorioDoMes financeiro={financeiro} />
            </div>
        </>
    );
}

Financeiro.layout = {
    breadcrumbs: [{ title: 'Financeiro', href: FinanceiroController.index() }],
};
