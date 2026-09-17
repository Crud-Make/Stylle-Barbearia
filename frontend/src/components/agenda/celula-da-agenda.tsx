import { Plus } from 'lucide-react';
import type { SituacaoDaFaixa } from '@/lib/agenda';
import { cn } from '@/lib/utils';

/** Uma faixa de 30 min sem cliente: fora da jornada, almoço ou vaga livre (clicável para quem marca). */
export default function CelulaDaAgenda({
    situacao,
    hora,
    barbeiro,
    linha,
    coluna,
    mostrarRotulo,
    aoMarcar,
}: {
    situacao: SituacaoDaFaixa;
    hora: string;
    barbeiro: string;
    linha: number;
    coluna: number;
    mostrarRotulo: boolean;
    aoMarcar?: () => void;
}) {
    const lugar = { gridRow: linha, gridColumn: coluna };
    const borda = cn(
        'border-b border-l',
        hora.endsWith(':00') && 'border-b-border/40',
    );

    if (situacao === 'fora') {
        return <div style={lugar} className={cn(borda, 'bg-muted/40')} />;
    }

    if (situacao === 'almoco') {
        return (
            <div
                style={lugar}
                className={cn(
                    borda,
                    'bg-muted/60 text-muted-foreground flex items-center px-3 text-xs',
                )}
            >
                {mostrarRotulo && '🍽️ Almoço'}
            </div>
        );
    }

    if (aoMarcar === undefined) {
        return <div style={lugar} className={borda} />;
    }

    return (
        <div style={lugar} className={cn(borda, 'p-1')}>
            <button
                type="button"
                onClick={aoMarcar}
                aria-label={`Marcar ${hora} com ${barbeiro}`}
                className="text-muted-foreground/70 hover:border-primary/40 hover:bg-primary/5 hover:text-primary focus-visible:ring-ring/50 flex size-full items-center gap-1.5 rounded-md border border-transparent px-2 text-xs transition-colors focus-visible:ring-2 focus-visible:outline-none"
            >
                <Plus className="size-3.5" />
                Livre
            </button>
        </div>
    );
}
