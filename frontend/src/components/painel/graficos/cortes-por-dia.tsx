import { formatarCentavos } from '@/lib/formato';
import { alturaDaBarra, corDoDia, desempenho, diaEMes } from '@/lib/graficos';
import type { DiaNaTela } from '@/types/painel';

const ALTURA = 150;

function Barras({
    dias,
    maior,
    metaPorDia,
}: {
    dias: DiaNaTela[];
    maior: number;
    metaPorDia: number | null;
}) {
    return (
        <div
            className="flex items-end gap-1 sm:gap-2"
            style={{ height: ALTURA + 20 }}
        >
            {dias.map((dia, indice) => (
                <div
                    key={dia.data}
                    className="flex flex-1 flex-col items-center"
                    title={`${diaEMes(dia.data)}: ${dia.atendimentos} cortes`}
                >
                    <span className="text-muted-foreground mb-1 text-[11px] font-semibold tabular-nums">
                        {dia.atendimentos === 0 ? '—' : dia.atendimentos}
                    </span>
                    <div
                        className="w-full rounded-t"
                        style={{
                            height: alturaDaBarra(
                                dia.atendimentos,
                                maior,
                                ALTURA,
                            ),
                            background: corDoDia(
                                dia.atendimentos,
                                metaPorDia,
                                indice === dias.length - 1,
                            ),
                        }}
                    />
                </div>
            ))}
        </div>
    );
}

function Legenda({ metaPorDia }: { metaPorDia: number }) {
    return (
        <div className="text-muted-foreground flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
            <span className="flex items-center gap-1.5">
                <span
                    aria-hidden="true"
                    className="size-2.5 rounded-sm"
                    style={{ background: desempenho.bateu }}
                />
                bateu os {metaPorDia} do dia
            </span>
            <span className="flex items-center gap-1.5">
                <span
                    aria-hidden="true"
                    className="size-2.5 rounded-sm"
                    style={{ background: desempenho.abaixo }}
                />
                ficou abaixo
            </span>
            <span className="flex items-center gap-1.5">
                <span
                    aria-hidden="true"
                    className="size-2.5 rounded-sm"
                    style={{ background: desempenho.parado }}
                />
                sem movimento
            </span>
        </div>
    );
}

/** Cortes por dia nos últimos 14 dias, cada barra verde ou vermelha contra a meta diária. */
export default function CortesPorDia({
    dias,
    metaPorDia = null,
}: {
    dias: DiaNaTela[];
    metaPorDia?: number | null;
}) {
    const maior = Math.max(...dias.map((d) => d.atendimentos), 0);
    const total = dias.reduce((soma, d) => soma + d.atendimentos, 0);
    const media = dias.length === 0 ? 0 : Math.round(total / dias.length);
    const faturado = dias.reduce(
        (soma, d) => soma + (d.faturamentoCentavos ?? 0),
        0,
    );
    const mostrarValor = dias.some((d) => d.faturamentoCentavos !== undefined);

    return (
        <div className="bg-card flex flex-col gap-3 rounded-xl border p-5 shadow-sm">
            <div className="flex flex-wrap items-baseline justify-between gap-2">
                <h3 className="font-semibold">Cortes por dia</h3>
                <span className="text-muted-foreground text-xs">
                    últimos 14 dias · média de {media} por dia
                </span>
            </div>

            {total === 0 ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    Nenhum corte lançado nos últimos 14 dias.
                </p>
            ) : (
                <>
                    <Barras dias={dias} maior={maior} metaPorDia={metaPorDia} />

                    <div className="flex gap-1 border-t pt-2 sm:gap-2">
                        {dias.map((dia) => (
                            <span
                                key={dia.data}
                                className="text-muted-foreground flex-1 text-center text-[10px] tabular-nums"
                            >
                                {diaEMes(dia.data)}
                            </span>
                        ))}
                    </div>

                    {metaPorDia !== null && metaPorDia > 0 && (
                        <Legenda metaPorDia={metaPorDia} />
                    )}

                    {mostrarValor && (
                        <span className="text-muted-foreground text-xs">
                            {formatarCentavos(faturado)} em serviços no período
                        </span>
                    )}
                </>
            )}
        </div>
    );
}
