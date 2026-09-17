import { Link } from '@inertiajs/react';
import { CalendarCheck } from 'lucide-react';
import AgendarController from '@/actions/App/Http/Controllers/Agendar/AgendarController';
import { Button } from '@/components/ui/button';
import { formatarDataPorExtenso } from '@/lib/formato';
import type { AgendamentoConfirmadoData } from '@/types';

/** O que o cliente vê depois de marcar: quando, com quem e o quê. */
export default function AgendamentoConfirmado({
    agendamento,
}: {
    agendamento: AgendamentoConfirmadoData;
}) {
    const primeiroNome = agendamento.cliente.split(' ')[0];

    return (
        <div className="animate-in fade-in zoom-in-95 flex flex-col items-center gap-6 text-center duration-300">
            <span className="bg-foreground text-background flex size-14 items-center justify-center rounded-full">
                <CalendarCheck className="size-7" aria-hidden />
            </span>
            <div className="space-y-1">
                <h2 className="text-2xl font-semibold tracking-tight">
                    Tudo certo, {primeiroNome}!
                </h2>
                <p className="text-muted-foreground">
                    Seu horário está marcado.
                </p>
            </div>

            <dl className="bg-card w-full divide-y rounded-xl border text-left">
                {[
                    [
                        'Quando',
                        `${formatarDataPorExtenso(agendamento.data)}, às ${agendamento.hora}`,
                    ],
                    ['Barbeiro', agendamento.barbeiro],
                    ['Serviços', agendamento.servicos],
                ].map(([rotulo, valor]) => (
                    <div
                        key={rotulo}
                        className="flex flex-col gap-0.5 px-4 py-3"
                    >
                        <dt className="text-muted-foreground text-xs uppercase">
                            {rotulo}
                        </dt>
                        <dd className="font-medium">{valor}</dd>
                    </div>
                ))}
            </dl>

            <p className="text-muted-foreground text-sm">
                Chegue uns minutinhos antes. Se precisar desmarcar, chame a
                barbearia no WhatsApp.
            </p>
            <Button variant="outline" asChild>
                <Link href={AgendarController.index.url()}>
                    Marcar outro horário
                </Link>
            </Button>
        </div>
    );
}
