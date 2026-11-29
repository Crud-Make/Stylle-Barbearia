/** Quantas bebidas enchem o copo; shortcut: escala fixa, trocar pela meta do expositor se um dia existir. */
const COPO_CHEIO = 20;

/** Um copo com água balançando dentro; enche conforme as bebidas vendidas no dia. */
export default function CopoDeAgua({ quantidade }: { quantidade: number }) {
    const nivel = Math.min(100, Math.max(12, (quantidade / COPO_CHEIO) * 100));

    return (
        <div
            className="relative mx-auto h-20 w-14 overflow-hidden rounded-b-2xl border-2 border-t-0 border-sky-400/60 bg-sky-50/40 dark:bg-sky-950/20"
            role="img"
            aria-label={`Copo com ${quantidade} bebidas`}
        >
            <div
                className="absolute inset-x-0 bottom-0 bg-sky-400/70 transition-[height] duration-700 dark:bg-sky-500/60"
                style={{ height: `${nivel}%` }}
            >
                <svg
                    viewBox="0 0 120 12"
                    preserveAspectRatio="none"
                    className="animate-onda absolute -top-2 left-0 h-3 w-[200%] fill-sky-400/70 dark:fill-sky-500/60"
                    aria-hidden
                >
                    <path d="M0 6 Q15 0 30 6 T60 6 T90 6 T120 6 V12 H0 Z" />
                </svg>
                <span className="animate-bolha absolute bottom-1 left-3 size-1.5 rounded-full bg-white/70" />
                <span className="animate-bolha absolute bottom-2 left-8 size-1 rounded-full bg-white/60 [animation-delay:0.8s]" />
            </div>
        </div>
    );
}
