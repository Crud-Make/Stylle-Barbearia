import { formatarCentavos } from '@/lib/formato';
import { alturaDaBarra, azul, diaEMes } from '@/lib/graficos';
import { cn } from '@/lib/utils';
import type { DiaDoFinanceiroData } from '@/types';

const ALTURA = 150;

/** O número do dia embaixo da barra; no celular, só de 5 em 5 (e o dia 1), para caber. */
function RotuloDoDia({ data }: { data: string }) {
    const dia = Number(data.slice(8, 10));

    return (
        <span
            className={cn(
                'text-muted-foreground flex-1 text-center text-[10px] tabular-nums',
                dia !== 1 && dia % 5 !== 0 && 'invisible sm:visible',
            )}
        >
            {dia}
        </span>
    );
}

/** Entradas de cada dia do mês em barras, do dia 1 até o último dia (ou hoje). */
export default function EntradasPorDia({
    dias,
}: {
    dias: DiaDoFinanceiroData[];
}) {
    const maior = Math.max(...dias.map((d) => d.entradasCentavos), 0);

    return (
        <div className="bg-card flex flex-col gap-3 rounded-xl border p-5 shadow-sm">
            <h3 className="font-semibold">Entradas por dia</h3>

            {maior === 0 ? (
                <p className="text-muted-foreground py-8 text-center text-sm">
                    Nada lançado no caixa neste mês.
                </p>
            ) : (
                <>
                    <div
                        className="flex items-end gap-0.5 sm:gap-1"
                        style={{ height: ALTURA }}
                    >
                        {dias.map((dia) => (
                            <div
                                key={dia.data}
                                className="flex h-full flex-1 items-end"
                                title={`${diaEMes(dia.data)}: ${formatarCentavos(dia.entradasCentavos)}`}
                            >
                                <div
                                    className="w-full rounded-t"
                                    style={{
                                        height: alturaDaBarra(
                                            dia.entradasCentavos,
                                            maior,
                                            ALTURA,
                                        ),
                                        background:
                                            dia.entradasCentavos > 0
                                                ? azul.forte
                                                : azul.vazio,
                                    }}
                                />
                            </div>
                        ))}
                    </div>
                    <div className="flex gap-0.5 border-t pt-2 sm:gap-1">
                        {dias.map((dia) => (
                            <RotuloDoDia key={dia.data} data={dia.data} />
                        ))}
                    </div>
                </>
            )}
        </div>
    );
}
