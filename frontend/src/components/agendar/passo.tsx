import { useEffect, useRef } from 'react';
import type { ReactNode } from 'react';

/**
 * Um passo numerado do agendamento, com o título e o que já foi escolhido ao lado. Do segundo em
 * diante, ao aparecer, a tela desce até ele.
 */
export default function Passo({
    numero,
    titulo,
    detalhe,
    children,
}: {
    numero: number;
    titulo: string;
    detalhe?: ReactNode;
    children: ReactNode;
}) {
    const ref = useRef<HTMLElement>(null);

    useEffect(() => {
        if (numero > 1) {
            ref.current?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }, [numero]);

    return (
        <section
            ref={ref}
            aria-labelledby={`passo-${numero}`}
            className="animate-in fade-in slide-in-from-bottom-2 flex scroll-mt-4 flex-col gap-3 duration-300"
        >
            <header className="flex items-baseline gap-3">
                <span
                    aria-hidden
                    className="border-foreground/20 text-muted-foreground flex size-6 shrink-0 items-center justify-center rounded-full border text-xs font-medium tabular-nums"
                >
                    {numero}
                </span>
                <h2 id={`passo-${numero}`} className="text-base font-medium">
                    {titulo}
                </h2>
                {detalhe !== undefined && (
                    <span className="text-muted-foreground ml-auto text-sm tabular-nums">
                        {detalhe}
                    </span>
                )}
            </header>
            {children}
        </section>
    );
}
