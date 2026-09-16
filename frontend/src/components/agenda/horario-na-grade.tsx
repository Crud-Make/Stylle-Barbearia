import MenuDoHorario from '@/components/agenda/menu-do-horario';
import { cn } from '@/lib/utils';
import type { HorarioMarcadoData, StatusAgendamento } from '@/types';

const cores: Record<StatusAgendamento, string> = {
    agendado: 'border-l-primary bg-primary/10',
    atendido:
        'border-l-emerald-600 bg-emerald-500/10 dark:border-l-emerald-400',
    faltou: 'border-l-destructive bg-destructive/5 text-muted-foreground',
    cancelado: 'border-l-muted-foreground bg-muted',
};

/** Cliente marcado na grade; o menu "⋯" dá falta ou desmarca. */
export default function HorarioNaGrade({
    horario,
    linha,
    faixas,
    coluna,
    podeMarcar,
}: {
    horario: HorarioMarcadoData;
    linha: number;
    faixas: number;
    coluna: number;
    podeMarcar: boolean;
}) {
    const podeAlterar = podeMarcar && horario.status === 'agendado';
    const cliente = horario.cliente ?? horario.observacao ?? 'Sem cadastro';

    return (
        <div
            style={{ gridRow: `${linha} / span ${faixas}`, gridColumn: coluna }}
            className="border-b border-l p-1"
        >
            <div
                className={cn(
                    'flex h-full items-start gap-1 overflow-hidden rounded-md border border-l-4 py-1 pr-1 pl-2 text-xs',
                    cores[horario.status],
                )}
            >
                <div
                    className={cn(
                        'min-w-0 flex-1',
                        faixas === 1
                            ? 'flex items-baseline gap-1.5'
                            : 'flex flex-col gap-0.5',
                    )}
                >
                    <span className="text-muted-foreground shrink-0 tabular-nums">
                        {faixas === 1
                            ? horario.inicio
                            : `${horario.inicio}–${horario.fim}`}
                    </span>
                    <span
                        className={cn(
                            'text-foreground truncate font-medium',
                            horario.status === 'faltou' &&
                                'text-muted-foreground line-through',
                        )}
                    >
                        {horario.status === 'atendido' && '✅ '}
                        {horario.status === 'faltou' && '❌ '}
                        {cliente}
                    </span>
                    {faixas > 1 && (
                        <span className="text-muted-foreground truncate">
                            {horario.status === 'faltou'
                                ? 'Faltou'
                                : horario.servicos}
                        </span>
                    )}
                </div>
                {podeAlterar && (
                    <MenuDoHorario horario={horario} cliente={cliente} />
                )}
            </div>
        </div>
    );
}
