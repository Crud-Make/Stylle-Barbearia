import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

/** Um número do dia com rótulo em cima e uma linha de contexto embaixo. */
export default function CartaoDeIndicador({
    rotulo,
    valor,
    detalhe,
    destaque = false,
    grafico,
}: {
    rotulo: string;
    valor: ReactNode;
    detalhe?: ReactNode;
    destaque?: boolean;
    grafico?: ReactNode;
}) {
    return (
        <div className="bg-card flex flex-col gap-2 rounded-xl border p-6 shadow-sm">
            <span className="text-muted-foreground text-sm">{rotulo}</span>
            <span
                className={cn(
                    'font-semibold',
                    destaque
                        ? 'text-5xl leading-[52px] tracking-tighter'
                        : 'text-3xl leading-9 tracking-tight',
                )}
            >
                {valor}
            </span>
            {detalhe !== undefined && (
                <span className="text-muted-foreground text-sm">{detalhe}</span>
            )}
            {grafico !== undefined && <div className="mt-1">{grafico}</div>}
        </div>
    );
}
