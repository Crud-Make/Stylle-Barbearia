import LogoDoWhatsapp from '@/components/logo-do-whatsapp';
import { Button } from '@/components/ui/button';
import { useMarca } from '@/hooks/use-marca';
import { linkDoWhatsapp, mensagemDeConfirmacao } from '@/lib/whatsapp';
import type { AgendamentoConfirmadoData } from '@/types';

/** Abre o WhatsApp da barbearia com a confirmação pronta; sem número configurado, não aparece. */
export default function BotaoDoWhatsapp({
    agendamento,
}: {
    agendamento: AgendamentoConfirmadoData;
}) {
    const { whatsapp } = useMarca();

    if (whatsapp === null || whatsapp === undefined) {
        return null;
    }

    return (
        <Button
            asChild
            size="lg"
            className="h-12 w-full bg-[#25D366] text-base font-semibold text-white hover:bg-[#1EBE5A]"
        >
            <a
                href={linkDoWhatsapp(
                    whatsapp,
                    mensagemDeConfirmacao(agendamento),
                )}
                target="_blank"
                rel="noreferrer"
            >
                <LogoDoWhatsapp />
                Confirmar no WhatsApp
            </a>
        </Button>
    );
}
