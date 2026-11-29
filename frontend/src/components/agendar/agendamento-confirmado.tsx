import { Link } from '@inertiajs/react';
import { CalendarCheck } from 'lucide-react';
import AgendarController from '@/actions/App/Http/Controllers/Agendar/AgendarController';
import BotaoDoWhatsapp from '@/components/agendar/botao-do-whatsapp';
import { Button } from '@/components/ui/button';
import { formatarDataPorExtenso, formatarDinheiro } from '@/lib/formato';
import type { AgendamentoConfirmadoData } from '@/types';

/** O que o cliente vê depois de marcar: quando, com quem e o quê, e o botão do WhatsApp. Pago no link, mostra o valor. */
export default function AgendamentoConfirmado({
    agendamento,
    pago,
}: {
    agendamento: AgendamentoConfirmadoData;
    /** Valor pago no Pix ("45.00"), quando o link cobra. */
    pago?: string;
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
                    {pago
                        ? 'Horário pago e confirmado.'
                        : 'Seu horário está marcado.'}
                </p>
            </div>
            {pago && (
                <span className="rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-300">
                    Pago {formatarDinheiro(pago)} no Pix
                </span>
            )}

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

            <BotaoDoWhatsapp agendamento={agendamento} />

            <p className="text-muted-foreground text-sm">
                {pago
                    ? 'Precisa remarcar? Chame a barbearia no WhatsApp até 2 horas antes e o pagamento vale para o novo horário. Se faltar, o valor não volta.'
                    : 'Chegue uns minutinhos antes. Se precisar desmarcar, chame a barbearia no WhatsApp.'}
            </p>
            <Button variant="outline" asChild>
                <Link href={AgendarController.index.url()}>
                    Marcar outro horário
                </Link>
            </Button>
        </div>
    );
}
