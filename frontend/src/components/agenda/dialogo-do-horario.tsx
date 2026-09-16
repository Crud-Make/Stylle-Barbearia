import { router } from '@inertiajs/react';
import { useState } from 'react';
import AgendaController from '@/actions/App/Http/Controllers/Agenda/AgendaController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { formatarTelefone } from '@/lib/formato';
import type { HorarioMarcadoData, StatusAgendamento } from '@/types';

const nomesDeStatus: Record<StatusAgendamento, string> = {
    agendado: 'Marcado',
    atendido: 'Atendido',
    faltou: 'Faltou',
    cancelado: 'Cancelado',
};

/** Detalhes de um horário marcado, com falta e cancelamento para quem pode marcar. */
export default function DialogoDoHorario({
    horario,
    barbeiro,
    podeMarcar,
    aoFechar,
}: {
    horario: HorarioMarcadoData | null;
    barbeiro: string;
    podeMarcar: boolean;
    aoFechar: () => void;
}) {
    const [enviando, setEnviando] = useState(false);

    function alterar(status: 'faltou' | 'cancelado') {
        if (horario === null) {
            return;
        }

        router.put(
            AgendaController.update.url(horario.id),
            { status },
            {
                preserveScroll: true,
                onStart: () => setEnviando(true),
                onFinish: () => setEnviando(false),
                onSuccess: aoFechar,
            },
        );
    }

    return (
        <Dialog
            open={horario !== null}
            onOpenChange={(aberto) => !aberto && aoFechar()}
        >
            <DialogContent className="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle className="flex items-center gap-2">
                        {horario?.cliente ?? 'Sem cadastro'}
                        {horario && (
                            <Badge variant="outline">
                                {nomesDeStatus[horario.status]}
                            </Badge>
                        )}
                    </DialogTitle>
                    <DialogDescription className="tabular-nums">
                        {horario?.inicio} às {horario?.fim} com {barbeiro}
                    </DialogDescription>
                </DialogHeader>

                <dl className="grid grid-cols-[6rem_1fr] gap-y-2 text-sm">
                    <dt className="text-muted-foreground">Serviços</dt>
                    <dd>{horario?.servicos || '—'}</dd>
                    <dt className="text-muted-foreground">Telefone</dt>
                    <dd>
                        {horario?.telefone
                            ? formatarTelefone(horario.telefone)
                            : '—'}
                    </dd>
                    <dt className="text-muted-foreground">Observação</dt>
                    <dd>{horario?.observacao ?? '—'}</dd>
                </dl>

                {podeMarcar && horario?.status === 'agendado' && (
                    <DialogFooter className="gap-2">
                        <Button
                            variant="outline"
                            disabled={enviando}
                            onClick={() => alterar('cancelado')}
                        >
                            Cancelar horário
                        </Button>
                        <Button
                            variant="destructive"
                            disabled={enviando}
                            onClick={() => alterar('faltou')}
                        >
                            Cliente faltou
                        </Button>
                    </DialogFooter>
                )}
            </DialogContent>
        </Dialog>
    );
}
