import MenuDoHorario from '@/components/agenda/menu-do-horario';
import TextoDoHorario from '@/components/agenda/texto-do-horario';
import WhatsappDoHorario from '@/components/agenda/whatsapp-do-horario';
import type { ArrasteDeHorario } from '@/hooks/use-arraste-de-horario';
import { TIPO_DO_ARRASTE } from '@/lib/agenda';
import { corDoBarbeiro } from '@/lib/cores';
import { cn } from '@/lib/utils';
import type { HorarioMarcadoData, StatusAgendamento } from '@/types';

/**
 * Falta e desmarcado ficam apagados; agendado e atendido levam a cor do barbeiro (o ✅ diz quem já foi).
 * O guardado esperando o Pix do link fica tracejado, em âmbar, até pagar ou a reserva vencer.
 */
const coresDaSituacao: Partial<Record<StatusAgendamento, string>> = {
    faltou: 'border-l-destructive bg-destructive/5 text-muted-foreground',
    cancelado: 'border-l-muted-foreground bg-muted',
    aguardando_pagamento:
        'border-dashed border-amber-500 bg-amber-50 text-amber-900 dark:bg-amber-950/40 dark:text-amber-200',
};

/** Cliente marcado na grade, na cor do barbeiro: arrasta para remarcar; o menu "⋯" dá falta ou desmarca; com telefone, o WhatsApp abre a confirmação. */
export default function HorarioNaGrade({
    horario,
    dia,
    barbeiro,
    linha,
    faixas,
    coluna,
    cor,
    podeMarcar,
    arraste,
}: {
    horario: HorarioMarcadoData;
    dia: string;
    barbeiro: string;
    linha: number;
    faixas: number;
    coluna: number;
    /** Posição do barbeiro na grade inteira, que dá a cor. */
    cor: number;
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
                    coresDaSituacao[horario.status] ?? corDoBarbeiro(cor).bloco,
                    horario.status === 'atendido' && 'opacity-70',
                )}
            >
                <TextoDoHorario
                    horario={horario}
                    faixas={faixas}
                    cliente={cliente}
                />
                {horario.status === 'agendado' && horario.telefone && (
                    <WhatsappDoHorario
                        telefone={horario.telefone}
                        cliente={cliente}
                        dia={dia}
                        hora={horario.inicio}
                        barbeiro={barbeiro}
                        servicos={horario.servicos}
                    />
                )}
                {podeMarcar && horario.status !== 'faltou' && (
                    <MenuDoHorario horario={horario} cliente={cliente} />
                )}
            </div>
        </div>
    );
}
