import { Link } from '@inertiajs/react';
import { Timer } from 'lucide-react';
import AgendarController from '@/actions/App/Http/Controllers/Agendar/AgendarController';
import { Button } from '@/components/ui/button';
import type { PixDoLinkData, StatusPagamento } from '@/types';

/** O que dizer quando o Pix não confirmou o horário. */
const MENSAGENS: Partial<Record<StatusPagamento, [string, string]>> = {
    expirado: [
        'O tempo acabou',
        'Não recebemos o Pix em 15 minutos, então o horário das {hora} foi liberado.',
    ],
    falhou: [
        'Não conseguimos gerar o Pix',
        'O horário das {hora} foi liberado. Tente de novo em instantes ou chame a barbearia no WhatsApp.',
    ],
    pago_sem_horario: [
        'Recebemos o seu Pix',
        'Mas o horário das {hora} já tinha sido pego. A barbearia vai chamar você no WhatsApp para remarcar.',
    ],
};

/** Pix vencido, que não saiu ou que caiu tarde demais: explica e deixa escolher de novo. */
export default function PixEncerrado({ pix }: { pix: PixDoLinkData }) {
    const [titulo, texto] = MENSAGENS[pix.status] ?? MENSAGENS.expirado!;

    return (
        <div className="animate-in fade-in flex flex-col items-center gap-5 text-center duration-300">
            <span className="bg-destructive/10 text-destructive flex size-14 items-center justify-center rounded-full">
                <Timer className="size-7" aria-hidden />
            </span>
            <div className="space-y-1">
                <h2 className="text-2xl font-semibold tracking-tight">
                    {titulo}
                </h2>
                <p className="text-muted-foreground">
                    {texto.replace('{hora}', pix.horario.hora)}
                </p>
            </div>
            <Button size="lg" className="h-12 w-full text-base" asChild>
                <Link href={AgendarController.index.url()}>
                    Escolher de novo
                </Link>
            </Button>
            {pix.status === 'expirado' && (
                <p className="text-muted-foreground text-sm">
                    Já pagou? Fique tranquilo: se o Pix cair, a barbearia vê o
                    pagamento e chama você no WhatsApp.
                </p>
            )}
        </div>
    );
}
