import type { ButtonHTMLAttributes } from 'react';
import { cn } from '@/lib/utils';

/** Botão de escolha do link: contorno quando livre, preenchido quando escolhido. */
export default function Opcao({
    escolhida,
    className,
    ...props
}: ButtonHTMLAttributes<HTMLButtonElement> & { escolhida: boolean }) {
    return (
        <button
            type="button"
            aria-pressed={escolhida}
            className={cn(
                'bg-card hover:border-foreground/40 focus-visible:ring-ring/50 rounded-lg border transition-colors focus-visible:ring-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-35',
                escolhida &&
                    'border-foreground bg-foreground text-background hover:border-foreground',
                className,
            )}
            {...props}
        />
    );
}
