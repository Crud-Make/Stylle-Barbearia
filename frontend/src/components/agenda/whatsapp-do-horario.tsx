import LogoDoWhatsapp from '@/components/logo-do-whatsapp';
import {
    confirmacaoParaOCliente,
    linkDoAppDoWhatsapp,
    numeroParaOWhatsapp,
} from '@/lib/whatsapp';

/** Ícone do WhatsApp no horário: abre o WhatsApp instalado no PC na conversa com o cliente e a confirmação já escrita; é só enviar. */
export default function WhatsappDoHorario({
    telefone,
    ...horario
}: {
    telefone: string;
    cliente: string;
    dia: string;
    hora: string;
    barbeiro: string;
    servicos: string;
}) {
    return (
        <a
            href={linkDoAppDoWhatsapp(
                numeroParaOWhatsapp(telefone),
                confirmacaoParaOCliente(horario),
            )}
            draggable={false}
            onMouseDown={(e) => e.stopPropagation()}
            className="hover:bg-background/80 -my-0.5 rounded p-0.5 text-[#25D366]"
            title="Confirmar no WhatsApp"
            aria-label={`Confirmar no WhatsApp com ${horario.cliente}`}
        >
            <LogoDoWhatsapp className="size-4" />
        </a>
    );
}
