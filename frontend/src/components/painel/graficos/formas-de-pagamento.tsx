import { formatarCentavos } from '@/lib/formato';
import { corDaForma, larguraDaParte, nomeDaForma } from '@/lib/graficos';
import type { FatiaNaTela } from '@/types/painel';

/** Como o dia foi pago: uma barra repartida e a lista com o nome e o número de cada forma. */
export default function FormasDePagamento({
    formas,
}: {
    formas: FatiaNaTela[];
}) {
    const cortes = formas.reduce((soma, f) => soma + f.atendimentos, 0);
    const total = formas.reduce((soma, f) => soma + (f.valorCentavos ?? 0), 0);
    const mostrarValor = formas.some((f) => f.valorCentavos !== undefined);

    return (
        <div className="bg-card flex flex-col gap-4 rounded-xl border p-5 shadow-sm">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <h3 className="font-semibold">Como pagaram hoje</h3>
                {mostrarValor && cortes > 0 && (
                    <span className="text-muted-foreground text-xs">
                        {formatarCentavos(total)} em {cortes} cortes
                    </span>
                )}
            </div>

            {cortes === 0 ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    Nenhum corte fechado hoje ainda.
                </p>
            ) : (
                <>
                    <div className="flex h-6 gap-0.5">
                        {formas.map((forma) => (
                            <div
                                key={forma.forma}
                                className="rounded"
                                style={{
                                    width: larguraDaParte(
                                        forma.atendimentos,
                                        cortes,
                                    ),
                                    background:
                                        corDaForma[forma.forma] ?? '#8a8880',
                                }}
                            />
                        ))}
                    </div>

                    <ul className="flex flex-col gap-2">
                        {formas.map((forma) => (
                            <li
                                key={forma.forma}
                                className="flex items-center gap-2 text-sm"
                            >
                                <span
                                    aria-hidden="true"
                                    className="size-2.5 shrink-0 rounded-sm"
                                    style={{
                                        background:
                                            corDaForma[forma.forma] ??
                                            '#8a8880',
                                    }}
                                />
                                <span className="grow">
                                    {nomeDaForma[forma.forma] ?? forma.forma}
                                </span>
                                <span className="text-muted-foreground tabular-nums">
                                    {forma.atendimentos}
                                </span>
                                {forma.valorCentavos !== undefined && (
                                    <span className="w-24 text-right font-semibold tabular-nums">
                                        {formatarCentavos(forma.valorCentavos)}
                                    </span>
                                )}
                            </li>
                        ))}
                    </ul>
                </>
            )}
        </div>
    );
}
