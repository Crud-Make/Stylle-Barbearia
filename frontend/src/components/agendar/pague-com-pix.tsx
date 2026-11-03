import CopiarCodigoPix from '@/components/agendar/copiar-codigo-pix';
import { Skeleton } from '@/components/ui/skeleton';
import { formatarDataPorExtenso, formatarDinheiro } from '@/lib/formato';
import { relogio } from '@/lib/pix';
import type { PixDoLinkData } from '@/types';

/** QR code, copia-e-cola e o relógio da reserva, enquanto o cliente paga no app do banco. */
export default function PagueComPix({
    pix,
    segundos,
}: {
    pix: PixDoLinkData;
    segundos: number;
}) {
    return (
        <div className="animate-in fade-in flex flex-col gap-5 duration-300">
            <div className="flex items-center justify-between rounded-xl bg-amber-100 px-4 py-3 font-semibold text-amber-900 dark:bg-amber-950/50 dark:text-amber-200">
                <span>Horário guardado por</span>
                <span className="font-mono text-lg tabular-nums">
                    {relogio(segundos)}
                </span>
            </div>

            <div className="text-center">
                <p className="text-muted-foreground text-sm">Pague no Pix</p>
                <p className="text-3xl font-semibold tabular-nums">
                    {formatarDinheiro(pix.valor)}
                </p>
            </div>

            {pix.qrCode && (
                <img
                    src={`data:image/png;base64,${pix.qrCode}`}
                    alt="QR code do Pix"
                    className="mx-auto size-48 rounded-xl border bg-white p-2"
                />
            )}

            {pix.copiaECola ? (
                <CopiarCodigoPix codigo={pix.copiaECola} />
            ) : (
                <div className="flex flex-col gap-3" aria-busy>
                    <Skeleton className="h-16 rounded-lg" />
                    <p className="text-muted-foreground text-center text-sm">
                        Gerando o seu Pix…
                    </p>
                </div>
            )}

            <p className="text-muted-foreground flex items-center justify-center gap-2 text-sm">
                <span className="size-2 animate-pulse rounded-full bg-amber-500 motion-reduce:animate-none" />
                Esperando o pagamento. A tela muda sozinha.
            </p>
            <p className="text-muted-foreground text-center text-sm">
                {formatarDataPorExtenso(pix.horario.data)}, às{' '}
                {pix.horario.hora} · {pix.horario.barbeiro} ·{' '}
                {pix.horario.servicos}
            </p>
        </div>
    );
}
