import { Plus } from 'lucide-react';
import type { CSSProperties } from 'react';
import { useState } from 'react';
import { TIPO_DO_ARRASTE } from '@/lib/agenda';
import { cn } from '@/lib/utils';

/** Vaga livre na grade: clicar abre a marcação; soltar um cliente arrastado remarca para esta hora. */
export default function VagaLivre({
    lugar,
    borda,
    hora,
    barbeiro,
    aoMarcar,
    aoSoltar,
}: {
    lugar: CSSProperties;
    borda: string;
    hora: string;
    barbeiro: string;
    aoMarcar: () => void;
    aoSoltar?: (horarioId: string) => void;
}) {
    const [alvo, setAlvo] = useState(false);

    return (
        <div
            style={lugar}
            className={cn(borda, 'p-1')}
            onDragOver={(e) => {
                if (
                    aoSoltar &&
                    e.dataTransfer.types.includes(TIPO_DO_ARRASTE)
                ) {
                    e.preventDefault();
                    setAlvo(true);
                }
            }}
            onDragLeave={(e) => {
                if (!e.currentTarget.contains(e.relatedTarget as Node)) {
                    setAlvo(false);
                }
            }}
            onDrop={(e) => {
                e.preventDefault();
                setAlvo(false);
                aoSoltar?.(e.dataTransfer.getData(TIPO_DO_ARRASTE));
            }}
        >
            <button
                type="button"
                onClick={aoMarcar}
                aria-label={`Marcar ${hora} com ${barbeiro}`}
                className={cn(
                    'text-muted-foreground/70 hover:border-primary/40 hover:bg-primary/5 hover:text-primary focus-visible:ring-ring/50 flex size-full items-center gap-1.5 rounded-md border border-transparent px-2 text-xs transition-colors focus-visible:ring-2 focus-visible:outline-none',
                    alvo &&
                        'border-primary bg-primary/15 text-primary border-dashed',
                )}
            >
                <Plus className="size-3.5" />
                {alvo ? `Soltar às ${hora}` : 'Livre'}
            </button>
        </div>
    );
}
