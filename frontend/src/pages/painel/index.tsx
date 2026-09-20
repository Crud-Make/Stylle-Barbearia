import { Head, usePoll } from '@inertiajs/react';
import Heading from '@/components/heading';
import CartaoDoBarbeiro from '@/components/painel/cartao-do-barbeiro';
import EstoqueDoExpositor from '@/components/painel/estoque-do-expositor';
import GraficosDoPainel from '@/components/painel/graficos-do-painel';
import IndicadoresDoDia from '@/components/painel/indicadores-do-dia';
import ListaDoDia from '@/components/painel/lista-do-dia';
import MetaDaBarbearia from '@/components/painel/meta-da-barbearia';
import SeletorDeDia from '@/components/seletor-de-dia';
import { formatarDataPorExtenso } from '@/lib/formato';
import { dashboard } from '@/routes';
import type { EstoqueBaixoData } from '@/types';
import type { GraficosNaTela, ResumoNaTela } from '@/types/painel';

/** Painel do dia: cortes, dinheiro, meta da barbearia, cartão de cada barbeiro e a lista do dia. */
export default function Painel({
    data,
    resumo,
    expositor,
    podeEditarMeta,
    graficos,
}: {
    data: string;
    resumo: ResumoNaTela;
    expositor: EstoqueBaixoData[] | null;
    podeEditarMeta: boolean;
    graficos: GraficosNaTela;
}) {
    usePoll(60_000, { only: ['resumo'] });

    return (
        <>
            <Head title="📊 Painel" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-start justify-between gap-4 [&>header]:mb-0">
                    <Heading
                        title="📊 Painel"
                        description={formatarDataPorExtenso(data)}
                    />
                    <SeletorDeDia
                        data={data}
                        url={(iso) => dashboard.url({ query: { data: iso } })}
                        ateHoje
                    />
                </div>

                <IndicadoresDoDia
                    barbearia={resumo.barbearia}
                    porDia={graficos.porDia}
                />

                <MetaDaBarbearia
                    progresso={resumo.barbearia.progresso}
                    data={data}
                    podeEditar={podeEditarMeta}
                />

                {expositor !== null && (
                    <EstoqueDoExpositor bebidas={expositor} />
                )}

                <GraficosDoPainel
                    graficos={graficos}
                    barbeiros={resumo.barbeiros}
                    metaPorDia={resumo.barbearia.progresso?.metaPorDia ?? null}
                />

                {resumo.barbeiros.length > 0 && (
                    <div className="grid gap-4 md:grid-cols-2">
                        {resumo.barbeiros.map((cartao) => (
                            <CartaoDoBarbeiro
                                key={cartao.id}
                                cartao={cartao}
                                podeEditarMeta={podeEditarMeta}
                                porBarbeiroPorDia={graficos.porBarbeiroPorDia}
                                data={data}
                            />
                        ))}
                    </div>
                )}

                <ListaDoDia
                    atendimentos={resumo.atendimentos}
                    mostrarValor={resumo.atendimentos.some(
                        (a) => a.valorCentavos !== undefined,
                    )}
                />
            </div>
        </>
    );
}

Painel.layout = {
    breadcrumbs: [{ title: 'Painel', href: dashboard() }],
};
