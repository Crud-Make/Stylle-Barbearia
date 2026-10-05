import GraficoDoGanho from '@/components/meu/grafico-do-ganho';
import { formatarMes } from '@/lib/datas';
import { formatarCentavos } from '@/lib/formato';
import type { GanhoDoMesData } from '@/types';

/** Uma linha da conta do ganho: rótulo à esquerda, valor à direita. */
function Parte({ rotulo, centavos }: { rotulo: string; centavos: number }) {
    return (
        <div className="flex justify-between gap-4 text-sm">
            <dt className="text-muted-foreground">{rotulo}</dt>
            <dd className="font-medium tabular-nums">
                {formatarCentavos(centavos)}
            </dd>
        </div>
    );
}

/**
 * O "Recebe" do mês, igual ao Acerto do Financeiro: as partes da conta e o acumulado dia a dia
 * contra o mês passado.
 */
export default function GanhoDoMes({ ganho }: { ganho: GanhoDoMesData }) {
    return (
        <section
            aria-label="Meu ganho no mês"
            className="bg-card flex flex-col gap-4 rounded-xl border border-emerald-500/30 p-6 shadow-sm dark:border-emerald-400/25"
        >
            <div className="flex flex-col gap-1">
                <span className="text-muted-foreground text-sm">
                    💰 Meu ganho em {formatarMes(ganho.mes)}
                </span>
                <span className="text-4xl font-semibold tracking-tight tabular-nums">
                    {formatarCentavos(ganho.totalCentavos)}
                </span>
                <span className="text-muted-foreground text-xs">
                    A mesma conta do acerto, com a regra de comissão de hoje.
                </span>
            </div>
            <dl className="flex flex-col gap-1.5">
                {ganho.salarioCentavos > 0 && (
                    <Parte
                        rotulo="Salário fixo"
                        centavos={ganho.salarioCentavos}
                    />
                )}
                <Parte
                    rotulo="Comissão dos cortes"
                    centavos={ganho.comissaoServicosCentavos}
                />
                <Parte
                    rotulo="Comissão dos produtos"
                    centavos={ganho.comissaoProdutosCentavos}
                />
                <Parte rotulo="Caixinha" centavos={ganho.caixinhaCentavos} />
                {ganho.valesCentavos > 0 && (
                    <Parte rotulo="− Vales" centavos={-ganho.valesCentavos} />
                )}
            </dl>
            <GraficoDoGanho dias={ganho.dias} />
        </section>
    );
}
