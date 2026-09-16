import { router } from '@inertiajs/react';
import { Ban, MoreHorizontal, UserX } from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { formatarTelefone } from '@/lib/formato';
import type { HorarioMarcadoData } from '@/types';

function alterar(id: string, status: 'faltou' | 'cancelado') {
    router.put(
        AgendaController.update.url(id),
        { status },
        { preserveScroll: true },
    );
}

/** Menu "⋯" de um horário marcado: detalhes, falta e desmarcar. */
export default function MenuDoHorario({
    horario,
    cliente,
}: {
    horario: HorarioMarcadoData;
    cliente: string;
}) {
    return (
        <DropdownMenu>
            <DropdownMenuTrigger
                className="hover:bg-background/80 -my-0.5 rounded p-0.5"
                aria-label={`Opções do horário de ${cliente}`}
            >
                <MoreHorizontal className="size-4" />
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="w-60">
                <DropdownMenuLabel className="font-normal">
                    <p className="font-medium">{cliente}</p>
                    <p className="text-muted-foreground text-xs">
                        {horario.inicio}–{horario.fim} · {horario.servicos}
                        {horario.telefone &&
                            ` · ${formatarTelefone(horario.telefone)}`}
                    </p>
                </DropdownMenuLabel>
                <DropdownMenuSeparator />
                <DropdownMenuItem
                    onSelect={() => alterar(horario.id, 'faltou')}
                >
                    <UserX /> Cliente faltou
                </DropdownMenuItem>
                <DropdownMenuItem
                    variant="destructive"
                    onSelect={() => alterar(horario.id, 'cancelado')}
                >
                    <Ban /> Desmarcar horário
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
