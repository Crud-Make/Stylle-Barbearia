import { Badge } from '@/components/ui/badge';
import type { MovimentoDoExpositorData, TipoMovimentoExpositor } from '@/types';

const nomesDeMovimento: Record<TipoMovimentoExpositor, string> = {
    entrada: 'Reposição',
    saida: 'Venda',
    ajuste: 'Ajuste',
};

/** As 10 movimentações mais recentes do expositor: quando, bebida, tipo, quantidade e quem. */
export default function UltimasMovimentacoes({
    movimentos,
}: {
    movimentos: MovimentoDoExpositorData[];
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">Últimas movimentações</h3>
            <ul className="bg-card divide-y rounded-xl border shadow-sm">
                {movimentos.length === 0 && (
                    <li className="text-muted-foreground px-4 py-8 text-center text-sm">
                        Nenhuma movimentação ainda.
                    </li>
                )}
                {movimentos.map((movimento) => (
                    <li
                        key={movimento.id}
                        className="grid grid-cols-[1fr_auto] items-center gap-x-3 gap-y-1 px-4 py-3 sm:grid-cols-[6rem_1fr_6rem_4rem_10rem]"
                    >
                        <span className="text-muted-foreground order-3 text-sm tabular-nums sm:order-none">
                            {movimento.quando}
                        </span>
                        <span className="truncate font-medium">
                            {movimento.bebida}
                        </span>
                        <span className="order-4 justify-self-end sm:order-none sm:justify-self-start">
                            <Badge
                                variant={
                                    movimento.tipo === 'entrada'
                                        ? 'secondary'
                                        : 'outline'
                                }
                            >
                                {nomesDeMovimento[movimento.tipo]}
                            </Badge>
                        </span>
                        <span className="order-2 text-right font-semibold tabular-nums sm:order-none">
                            {movimento.quantidade > 0
                                ? `+${movimento.quantidade}`
                                : `−${Math.abs(movimento.quantidade)}`}
                        </span>
                        <span className="text-muted-foreground order-5 col-span-2 truncate text-sm sm:order-none sm:col-span-1">
                            {movimento.quem ?? 'Carga inicial'}
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}
