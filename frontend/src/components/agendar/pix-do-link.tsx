import AgendamentoConfirmado from '@/components/agendar/agendamento-confirmado';
import PagueComPix from '@/components/agendar/pague-com-pix';
import PixEncerrado from '@/components/agendar/pix-encerrado';
import { usePixDoLink } from '@/hooks/use-pix-do-link';
import type { PixDoLinkData } from '@/types';

/** Do Pix gerado até o fim: pagar, confirmado, ou o horário liberado. */
export default function PixDoLink({ inicial }: { inicial: PixDoLinkData }) {
    const { pix, segundos } = usePixDoLink(inicial);

    if (pix.status === 'pago') {
        return (
            <AgendamentoConfirmado agendamento={pix.horario} pago={pix.valor} />
        );
    }

    if (pix.status === 'pendente' && segundos > 0) {
        return <PagueComPix pix={pix} segundos={segundos} />;
    }

    return (
        <PixEncerrado
            pix={{
                ...pix,
                status: pix.status === 'pendente' ? 'expirado' : pix.status,
            }}
        />
    );
}
