import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

/** Fundo e borda com a cor do assunto: verde para entrada, vermelho para saída. */
const tons = {
    entrada:
        'border-emerald-500/30 bg-emerald-500/5 dark:border-emerald-400/25 dark:bg-emerald-400/5',
    saida: 'border-red-500/30 bg-red-500/5 dark:border-red-400/25 dark:bg-red-400/5',
} as const;

/** Um número do dia com rótulo em cima e uma linha de contexto embaixo. */
export default function CartaoDeIndicador({
    rotulo,
    valor,
    detalhe,
    destaque = false,
    grafico,
    tom,
}: {
    rotulo: string;
    valor: ReactNode;
    detalhe?: ReactNode;
    destaque?: boolean;
    grafico?: ReactNode;
    tom?: keyof typeof tons;
}) {
    return (
        <div
            className={cn(
                'bg-card flex flex-col gap-2 rounded-xl border p-6 shadow-sm',
                tom && tons[tom],
            )}
        >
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
