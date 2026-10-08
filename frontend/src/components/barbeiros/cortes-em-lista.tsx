import { formatarDiaMes } from '@/lib/datas';
import type { CorteFeitoData } from '@/types';

/**
 * Cada corte fechado no caixa no mês, em lista de celular: cliente e dia em cima; serviços e o
 * corte do cardápio embaixo, quando há.
 */
export default function CortesEmLista({
    cortes,
}: {
    cortes: CorteFeitoData[];
}) {
    return (
        <div className="flex flex-col gap-3">
            <h3 className="font-semibold">✂️ Cabelos cortados no mês</h3>
            {cortes.length === 0 ? (
                <p className="text-muted-foreground rounded-xl border border-dashed p-6 text-center text-sm">
                    Nenhum corte fechado no caixa neste mês.
                </p>
            ) : (
                <ul className="bg-card divide-y rounded-xl border shadow-sm">
                    {cortes.map((corte) => (
                        <li key={corte.id} className="flex flex-col gap-1 p-4">
                            <div className="flex items-baseline justify-between gap-3">
                                <span className="truncate font-medium">
                                    {corte.cliente ?? (
                                        <span className="text-muted-foreground font-normal">
                                            Sem cadastro
                                        </span>
                                    )}
                                </span>
                                <span className="text-muted-foreground shrink-0 text-sm tabular-nums">
                                    {formatarDiaMes(corte.data)}
                                    {corte.hora && ` · ${corte.hora}`}
                                </span>
                            </div>
                            {(corte.servicos || corte.corte) && (
                                <span className="text-muted-foreground text-sm">
                                    {[
                                        corte.servicos,
                                        corte.corte && `💈 ${corte.corte}`,
                                    ]
                                        .filter(Boolean)
                                        .join(' · ')}
                                </span>
                            )}
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
