import { emojiDaForma } from '@/lib/emojis';
import { formatarCentavos, formatarData } from '@/lib/formato';
import type { FiadoRecebidoData } from '@/types';

/** Fiados pagos no mês: quem, quando, quanto e em que forma. */
export default function RecebidosDoMes({
    recebidos,
    totalCentavos,
}: {
    recebidos: FiadoRecebidoData[];
    totalCentavos: number;
}) {
    if (recebidos.length === 0) {
        return null;
    }

    return (
        <section className="flex flex-col gap-3">
            <h2 className="font-semibold">
                ✅ Recebidos no mês · {formatarCentavos(totalCentavos)}
            </h2>
            <ul className="bg-card divide-y rounded-xl border">
                {recebidos.map((fiado) => (
                    <li
                        key={fiado.id}
                        className="flex items-center justify-between gap-3 px-4 py-3 text-sm"
                    >
                        <span>
                            {fiado.forma !== null && emojiDaForma[fiado.forma]}{' '}
                            {fiado.cliente}
                            <span className="text-muted-foreground">
                                {' '}
                                · {formatarData(fiado.recebidoEm)}
                            </span>
                        </span>
                        <span className="font-medium tabular-nums">
                            {formatarCentavos(fiado.valorCentavos)}
                        </span>
                    </li>
                ))}
            </ul>
        </section>
    );
}
