import { Plus } from 'lucide-react';
import { ALTURA_DA_FAIXA, faixaLivreNaJornada, paraHora } from '@/lib/agenda';
import { cn } from '@/lib/utils';
import type { BarbeiroNaAgendaData } from '@/types';

const FORA_DA_JORNADA =
    'bg-[repeating-linear-gradient(135deg,transparent_0_6px,var(--color-muted)_6px_12px)]';

/** Faixa de 30 min de uma coluna: listrada fora da jornada; vaga clicável para quem marca. */
export default function FaixaDaColuna({
    barbeiro,
    minuto,
    posicao,
    podeMarcar,
    aoEscolherVaga,
}: {
    barbeiro: BarbeiroNaAgendaData;
    minuto: number;
    posicao: number;
    podeMarcar: boolean;
    aoEscolherVaga: (barbeiro: BarbeiroNaAgendaData, hora: string) => void;
}) {
    const livre = faixaLivreNaJornada(barbeiro, minuto);
    const hora = paraHora(minuto);

    return (
        <div
            style={{ top: posicao * ALTURA_DA_FAIXA, height: ALTURA_DA_FAIXA }}
            className={cn(
                'absolute inset-x-0 border-t',
                minuto % 60 !== 0 && 'border-dashed',
                !livre && FORA_DA_JORNADA,
            )}
        >
            {livre && podeMarcar && (
                <button
                    type="button"
                    onClick={() => aoEscolherVaga(barbeiro, hora)}
                    aria-label={`Marcar ${hora} com ${barbeiro.nome}`}
                    className="text-muted-foreground hover:bg-accent focus-visible:bg-accent flex size-full items-center gap-1 px-2 text-xs opacity-0 transition hover:opacity-100 focus-visible:opacity-100"
                >
                    <Plus className="size-3.5" />
                    {hora}
                </button>
            )}
        </div>
    );
}
