import MenuDoHorario from '@/components/agenda/menu-do-horario';
import type { ArrasteDeHorario } from '@/hooks/use-arraste-de-horario';
import { TIPO_DO_ARRASTE } from '@/lib/agenda';
import { cn } from '@/lib/utils';
import type { HorarioMarcadoData, StatusAgendamento } from '@/types';

const cores: Record<StatusAgendamento, string> = {
    agendado: 'border-l-primary bg-primary/10',
    atendido:
        'border-l-emerald-600 bg-emerald-500/10 dark:border-l-emerald-400',
    faltou: 'border-l-destructive bg-destructive/5 text-muted-foreground',
    cancelado: 'border-l-muted-foreground bg-muted',
};

/** Cliente marcado na grade: arrasta para remarcar; o menu "⋯" dá falta ou desmarca. */
export default function HorarioNaGrade({
    horario,
    linha,
    faixas,
    coluna,
    podeMarcar,
    arraste,
}: {
    horario: HorarioMarcadoData;
    linha: number;
    faixas: number;
    coluna: number;
    podeMarcar: boolean;
    arraste: ArrasteDeHorario;
}) {
    const podeAlterar = podeMarcar && horario.status === 'agendado';
    const cliente = horario.cliente ?? horario.observacao ?? 'Sem cadastro';

    return (
        <div
            style={{ gridRow: `${linha} / span ${faixas}`, gridColumn: coluna }}
            className={cn(
                'relative z-[1] border-b border-l p-1',
                podeAlterar && 'cursor-grab active:cursor-grabbing',
                arraste.arrastando === horario.id &&
                    'pointer-events-none opacity-40',
            )}
            draggable={podeAlterar}
            title={podeAlterar ? 'Arraste para remarcar' : undefined}
            onDragStart={(e) => {
                e.dataTransfer.setData(TIPO_DO_ARRASTE, horario.id);
                e.dataTransfer.effectAllowed = 'move';
                arraste.comecar(horario.id);
            }}
            onDragEnd={arraste.terminar}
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
