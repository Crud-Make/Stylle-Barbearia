import { Link, router } from '@inertiajs/react';
import {
    Ban,
    BookOpen,
    MoreHorizontal,
    Pencil,
    UserRoundPen,
    UserX,
} from 'lucide-react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import { useAcoesDaAgenda } from '@/components/agenda/acoes-da-agenda';
import EscolhaDeCorteController from '@/actions/App/Http/Controllers/Cardapio/EscolhaDeCorteController';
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

/**
 * Menu "⋯" de um horário: detalhes, corte do cardápio e editar o cliente; trocar o cliente, falta e
 * desmarcar só enquanto está marcado.
 */
export default function MenuDoHorario({
    horario,
    cliente,
}: {
    horario: HorarioMarcadoData;
    cliente: string;
}) {
    const { trocarCliente, editarCliente } = useAcoesDaAgenda();
    const clienteId = horario.clienteId;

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
                <DropdownMenuItem asChild>
                    <Link href={EscolhaDeCorteController.edit(horario.id)}>
                        <BookOpen />
                        {horario.corte
                            ? `Corte: ${horario.corte}`
                            : 'Escolher corte'}
                    </Link>
                </DropdownMenuItem>
                {clienteId && editarCliente && (
                    <DropdownMenuItem onSelect={() => editarCliente(clienteId)}>
                        <Pencil /> Editar cliente
                    </DropdownMenuItem>
                )}
                {horario.status === 'agendado' && (
                    <>
                        <DropdownMenuItem
                            onSelect={() => trocarCliente(horario)}
                        >
                            <UserRoundPen /> Trocar cliente
                        </DropdownMenuItem>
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
                    </>
                )}
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
