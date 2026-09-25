import BarraDoRanking from '@/components/barbeiros/barra-do-ranking';
import { contagem, medalha } from '@/lib/ranking';
import { cn } from '@/lib/utils';
import type { ClienteNoRankingData } from '@/types';

/** Os clientes que mais indicaram no mês, com os pontos do mês em barra na régua do líder e o total acumulado. */
export default function RankingDeIndicacao({
    ranking,
}: {
    ranking: ClienteNoRankingData[];
}) {
    if (ranking.length === 0) {
        return (
            <div className="text-muted-foreground rounded-xl border border-dashed p-8 text-center text-sm">
                Nenhuma indicação neste mês. Cada pessoa trazida vale 10 pontos.
            </div>
        );
    }

    const maior = Math.max(...ranking.map((cliente) => cliente.pontos));

    return (
        <ol className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            {ranking.map((cliente) => (
                <li
                    key={cliente.id}
                    className={cn(
                        'bg-card flex flex-col gap-2 rounded-xl border px-4 py-3 shadow-sm',
                        cliente.posicao === 1 &&
                            'border-amber-500/40 bg-amber-500/10 dark:border-amber-400/30 dark:bg-amber-400/10',
                    )}
                >
                    <div className="flex items-center gap-3">
                        <span
                            className="w-8 shrink-0 text-center text-xl tabular-nums"
                            aria-label={`${cliente.posicao}º lugar`}
                        >
                            {medalha(cliente.posicao)}
                        </span>
                        <div className="flex min-w-0 flex-1 flex-col">
                            <span className="truncate font-medium">
                                {cliente.nome}
                            </span>
                            <span className="text-muted-foreground text-xs">
                                {contagem(
                                    cliente.indicacoes,
                                    'indicação',
                                    'indicações',
                                )}{' '}
                                · {cliente.pontosTotais} pts no total
                            </span>
                        </div>
                        <span className="shrink-0 font-semibold tabular-nums">
                            {cliente.pontos} pts
                        </span>
                    </div>
                    <BarraDoRanking
                        valor={cliente.pontos}
                        maior={maior}
                        lider={cliente.posicao === 1}
                    />
                </li>
            ))}
        </ol>
    );
}
