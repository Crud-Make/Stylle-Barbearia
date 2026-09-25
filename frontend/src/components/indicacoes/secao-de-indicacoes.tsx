import IndicacoesDoMes from '@/components/indicacoes/indicacoes-do-mes';
import RankingDeIndicacao from '@/components/indicacoes/ranking-de-indicacao';
import RegistrarIndicacao from '@/components/indicacoes/registrar-indicacao';
import type { ClienteParaMarcarData, IndicacoesDoMesData } from '@/types';

/** Parte de clientes do Ranking: quem mais indicou no mês, o botão de registrar e a lista. */
export default function SecaoDeIndicacoes({
    indicacoes,
    podeApagar,
    clientes,
}: {
    indicacoes: IndicacoesDoMesData;
    podeApagar: boolean;
    clientes: ClienteParaMarcarData[] | undefined;
}) {
    return (
        <section className="flex flex-col gap-4">
            <div className="flex flex-wrap items-center justify-between gap-3">
                <div className="flex flex-col gap-0.5">
                    <h3 className="font-semibold">
                        🤝 Clientes que mais indicaram
                    </h3>
                    <p className="text-muted-foreground text-sm">
                        10 pontos por pessoa trazida
                    </p>
                </div>
                <RegistrarIndicacao clientes={clientes} />
            </div>
            <RankingDeIndicacao ranking={indicacoes.ranking} />
            <IndicacoesDoMes
                indicacoes={indicacoes.indicacoes}
                podeApagar={podeApagar}
            />
        </section>
    );
}
