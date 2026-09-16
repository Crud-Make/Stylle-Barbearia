import { posicaoNaGrade } from '@/lib/agenda';
import { cn } from '@/lib/utils';
import type { HorarioMarcadoData, StatusAgendamento } from '@/types';

const cores: Record<StatusAgendamento, string> = {
    agendado: 'border-l-primary bg-primary/10 hover:bg-primary/15',
    atendido:
        'border-l-emerald-600 bg-emerald-500/10 hover:bg-emerald-500/15 dark:border-l-emerald-400',
    faltou: 'border-l-destructive bg-destructive/10 hover:bg-destructive/15 text-muted-foreground',
    cancelado: 'border-l-muted-foreground bg-muted',
};

/** Bloco de um horário marcado, na altura da sua duração; abre os detalhes ao clicar. */
export default function CartaoDoHorario({
    horario,
    inicioDaGrade,
    aoAbrir,
}: {
    horario: HorarioMarcadoData;
    inicioDaGrade: number;
    aoAbrir: (horario: HorarioMarcadoData) => void;
}) {
    const { top, height } = posicaoNaGrade(
        inicioDaGrade,
        horario.inicio,
        horario.fim,
    );
    const curto = height < 60;

    return (
        <button
            type="button"
            onClick={() => aoAbrir(horario)}
            style={{ top: top + 2, height: height - 4 }}
            className={cn(
                'absolute inset-x-1.5 z-10 flex flex-col overflow-hidden rounded-md border border-l-4 px-2 text-left text-xs shadow-xs transition-colors',
                curto ? 'justify-center' : 'gap-0.5 py-1.5',
                cores[horario.status],
            )}
        >
            <span className="flex items-baseline gap-1.5 truncate">
                <span className="text-muted-foreground tabular-nums">
                    {horario.inicio}
                </span>
                <span
                    className={cn(
                        'truncate font-medium',
                        horario.status === 'faltou' && 'line-through',
                    )}
                >
                    {horario.cliente ?? 'Sem cadastro'}
                </span>
            </span>
            <span className="text-muted-foreground truncate">
                {horario.servicos}
                {horario.observacao && ` · ${horario.observacao}`}
            </span>
        </button>
    );
}
