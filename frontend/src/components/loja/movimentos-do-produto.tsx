import type { MovimentoDaLojaData } from '@/types';

/** Entradas e saídas de estoque do produto no mês, no modal de vendas; as vendas ficam na lista de cima. */
export default function MovimentosDoProduto({
    movimentos,
    estoque,
}: {
    movimentos: MovimentoDaLojaData[];
    estoque: number | null;
}) {
    return (
        <section className="flex flex-col gap-2">
            <h3 className="flex items-center justify-between text-sm font-semibold">
                Entradas e saídas do estoque
                <span className="text-muted-foreground font-normal">
                    {estoque === null
                        ? 'Estoque sem contagem'
                        : `${estoque} no estoque`}
                </span>
            </h3>
            {movimentos.length === 0 ? (
                <p className="text-muted-foreground text-sm">
                    Nenhuma entrada ou saída de estoque neste mês.
                </p>
            ) : (
                <ul className="divide-y rounded-lg border">
                    {movimentos.map((m) => (
                        <li
                            key={m.id}
                            className="flex items-center gap-3 px-4 py-2 text-sm"
                        >
                            <span className="text-muted-foreground w-24 tabular-nums">
                                {m.quando}
                            </span>
                            <span className="flex-1 truncate">
                                {m.tipo === 'entrada'
                                    ? '📦 Entrada'
                                    : '📤 Saída'}
                                {m.motivo !== null && ` · ${m.motivo}`}
                                {m.registradoPor !== null &&
                                    ` · ${m.registradoPor}`}
                            </span>
                            <span className="font-semibold tabular-nums">
                                {m.tipo === 'entrada' ? '+' : '−'}
                                {m.quantidade}
                            </span>
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
}
