import { Head } from '@inertiajs/react';
import RankingController from '@/actions/App/Http/Controllers/Barbeiros/RankingController';
import PodioDoMes from '@/components/barbeiros/podio-do-mes';
import Heading from '@/components/heading';
import SecaoDeIndicacoes from '@/components/indicacoes/secao-de-indicacoes';
import SeletorDeMes from '@/components/seletor-de-mes';
import { formatarCentavos } from '@/lib/formato';
import { contagem } from '@/lib/ranking';
import type {
    ClienteParaMarcarData,
    IndicacoesDoMesData,
    RankingDosBarbeirosData,
} from '@/types';

/** Ranking do mês (gamificação): quem mais atendeu, vendeu serviço e produto, faturou, e os clientes que mais indicaram. */
export default function Ranking({
    ranking,
    indicacoes,
    podeApagarIndicacao,
    clientes,
}: {
    ranking: RankingDosBarbeirosData;
    indicacoes: IndicacoesDoMesData;
    podeApagarIndicacao: boolean;
    clientes?: ClienteParaMarcarData[];
}) {
    return (
        <>
            <Head title="🏆 Ranking" />

            <div className="mx-auto flex w-full max-w-6xl flex-col gap-6 p-4 md:p-6">
                <div className="flex flex-wrap items-center justify-between gap-3 [&>header]:mb-0">
                    <Heading
                        title="🏆 Ranking"
                        description="Quem se destacou no mês: barbeiros e clientes."
                    />
                    <SeletorDeMes
                        mes={ranking.mes}
                        url={(mes) =>
                            RankingController.index.url({ query: { mes } })
                        }
                    />
                </div>

                {ranking.atendimentos.length === 0 ? (
                    <div className="text-muted-foreground rounded-xl border border-dashed p-8 text-center text-sm">
                        Nenhum barbeiro atendendo. Cadastre em Equipe.
                    </div>
                ) : (
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <PodioDoMes
                            titulo="🙌 Quem mais atendeu"
                            descricao="Atendimentos fechados no caixa"
                            posicoes={ranking.atendimentos}
                            formatar={(n) =>
                                contagem(n, 'atendimento', 'atendimentos')
                            }
                        />
                        <PodioDoMes
                            titulo="✂️ Quem mais vendeu serviço"
                            descricao="Corte + barba contam 2"
                            posicoes={ranking.servicos}
                            formatar={(n) => contagem(n, 'serviço', 'serviços')}
                        />
                        <PodioDoMes
                            titulo="🧴 Quem mais vendeu produto"
                            descricao="Unidades de revenda, sem o expositor"
                            posicoes={ranking.produtos}
                            formatar={(n) => contagem(n, 'produto', 'produtos')}
                        />
                        <PodioDoMes
                            titulo="💰 Quem mais faturou"
                            descricao="Serviços, sem a caixinha"
                            posicoes={ranking.faturamento}
                            formatar={formatarCentavos}
                        />
                    </div>
                )}

                <SecaoDeIndicacoes
                    indicacoes={indicacoes}
                    podeApagar={podeApagarIndicacao}
                    clientes={clientes}
                />
            </div>
        </>
    );
}

Ranking.layout = {
    breadcrumbs: [{ title: 'Ranking', href: RankingController.index() }],
};
