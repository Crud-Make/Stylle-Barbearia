import { Badge } from '@/components/ui/badge';
import type { MovimentoDaLojaData, TipoMovimentoLoja } from '@/types';

const nomesDeMovimento: Record<TipoMovimentoLoja, string> = {
    entrada: '📦 Entrada',
    saida: '📤 Saída',
    venda: '🛒 Venda',
};

/** As últimas movimentações do estoque da loja: quando, produto, tipo, quantidade, quem e o motivo. */
export default function MovimentosDaLoja({
    movimentos,
}: {
    movimentos: MovimentoDaLojaData[];
}) {
    return (
        <section className="flex flex-col gap-3">
            <h2 className="font-semibold">Entradas e saídas do estoque</h2>
            <ul className="bg-card divide-y rounded-xl border shadow-sm">
                {movimentos.length === 0 && (
                    <li className="text-muted-foreground px-4 py-8 text-center text-sm">
                        Nenhuma movimentação ainda. Use "Entrada" no produto
                        quando chegar mercadoria.
                    </li>
                )}
                {movimentos.map((m) => (
                    <li
                        key={m.id}
                        className="grid grid-cols-[1fr_auto] items-center gap-x-3 gap-y-1 px-4 py-3 sm:grid-cols-[6.5rem_1fr_7rem_4rem_12rem]"
                    >
                        <span className="text-muted-foreground order-3 text-sm tabular-nums sm:order-none">
                            {m.quando}
                        </span>
                        <span className="truncate font-medium">
                            {m.produto}
                            {m.motivo !== null && (
                                <span className="text-muted-foreground font-normal">
                                    {' '}
                                    · {m.motivo}
                                </span>
                            )}
                        </span>
                        <span className="order-4 justify-self-end sm:order-none sm:justify-self-start">
                            <Badge
                                variant={
                                    m.tipo === 'entrada'
                                        ? 'secondary'
                                        : 'outline'
                                }
                            >
                                {nomesDeMovimento[m.tipo]}
                            </Badge>
                        </span>
                        <span className="order-2 text-right font-semibold tabular-nums sm:order-none">
                            {m.tipo === 'entrada' ? '+' : '−'}
                            {m.quantidade}
                        </span>
                        <span className="text-muted-foreground order-5 col-span-2 truncate text-sm sm:order-none sm:col-span-1">
                            {m.tipo === 'venda'
                                ? 'Caixa'
                                : (m.registradoPor ?? '—')}
                        </span>
                    </li>
                ))}
            </ul>
        </section>
    );
}
