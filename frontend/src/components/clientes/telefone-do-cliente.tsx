import { MessageCircle } from 'lucide-react';
import { formatarTelefone, linkDoWhatsApp } from '@/lib/formato';

/** Telefone no formato brasileiro, abrindo a conversa no WhatsApp em outra aba. */
export default function TelefoneDoCliente({
    telefone,
}: {
    telefone: string | null;
}) {
    if (telefone === null) {
        return (
            <span className="text-muted-foreground text-sm">Sem telefone</span>
        );
    }

    return (
        <a
            href={linkDoWhatsApp(telefone)}
            target="_blank"
            rel="noopener noreferrer"
            aria-label={`Conversar no WhatsApp com ${formatarTelefone(telefone)}`}
            className="hover:text-primary inline-flex min-h-11 w-fit items-center gap-2 text-sm font-medium tabular-nums underline-offset-4 hover:underline md:min-h-0"
        >
            <MessageCircle className="text-muted-foreground size-4" />
            {formatarTelefone(telefone)}
        </a>
    );
}
