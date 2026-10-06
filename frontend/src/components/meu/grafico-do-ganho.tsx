import { formatarCentavos } from '@/lib/formato';
import { pontosDaLinha } from '@/lib/meu-painel';
import type { GanhoDoDiaData } from '@/types';

const LARGURA = 300;
const ALTURA = 100;

/**
 * O ganho acumulado dia a dia (linha cheia) contra o do mês passado até o mesmo dia (tracejada).
 * Mês com um dia só ainda não tem linha.
 */
export default function GraficoDoGanho({ dias }: { dias: GanhoDoDiaData[] }) {
    if (dias.length < 2) {
        return null;
    }

    const valores = dias.flatMap((d) => [
        d.acumuladoCentavos,
        d.mesPassadoCentavos,
    ]);
    const escala = {
        menor: Math.min(0, ...valores),
        maior: Math.max(0, ...valores),
    };
    const ultimo = dias[dias.length - 1];

    return (
        <figure className="flex flex-col gap-2">
            <svg
                viewBox={`-2 -2 ${LARGURA + 4} ${ALTURA + 4}`}
                className="h-28 w-full overflow-visible"
                role="img"
                aria-label={`Ganho acumulado até o dia ${ultimo.dia}: ${formatarCentavos(ultimo.acumuladoCentavos)}; no mês passado, ${formatarCentavos(ultimo.mesPassadoCentavos)}`}
                preserveAspectRatio="none"
            >
                <polyline
                    points={pontosDaLinha(
                        dias.map((d) => d.mesPassadoCentavos),
                        dias.length,
                        escala,
                        LARGURA,
                        ALTURA,
                    )}
                    className="stroke-muted-foreground/60"
                    fill="none"
                    strokeWidth={2}
                    strokeDasharray="4 4"
                    vectorEffect="non-scaling-stroke"
                />
                <polyline
                    points={pontosDaLinha(
                        dias.map((d) => d.acumuladoCentavos),
                        dias.length,
                        escala,
                        LARGURA,
                        ALTURA,
                    )}
                    className="stroke-emerald-600 dark:stroke-emerald-400"
                    fill="none"
                    strokeWidth={2.5}
                    vectorEffect="non-scaling-stroke"
                />
            </svg>
            <figcaption className="text-muted-foreground flex flex-wrap gap-x-4 gap-y-1 text-xs">
                <span className="flex items-center gap-1.5">
                    <span className="h-0.5 w-4 rounded bg-emerald-600 dark:bg-emerald-400" />
                    Este mês
                </span>
                <span className="flex items-center gap-1.5">
                    <span className="border-muted-foreground/60 w-4 border-t-2 border-dashed" />
                    Mês passado até o dia {ultimo.dia}:{' '}
                    {formatarCentavos(ultimo.mesPassadoCentavos)}
                </span>
            </figcaption>
        </figure>
    );
}
