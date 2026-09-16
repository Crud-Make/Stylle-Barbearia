import { Badge } from '@/components/ui/badge';
import { formatarData } from '@/lib/formato';
import type { ClienteData } from '@/types';

/** A partir de quantos dias sem aparecer o cliente merece uma mensagem. */
const DIAS_PARA_SUMIDO = 30;

/** Última visita, total de atendimentos e o aviso de quem sumiu há mais de 30 dias. */
export default function VisitasDoCliente({
    cliente,
}: {
    cliente: ClienteData;
}) {
    if (cliente.ultimaVisita === null) {
        return (
            <span className="text-muted-foreground text-sm">
                Nenhuma visita ainda
            </span>
        );
    }

    const sumido =
        cliente.diasSemVisita !== null &&
        cliente.diasSemVisita > DIAS_PARA_SUMIDO;

    return (
        <div className="flex flex-col gap-1 text-sm">
            <span>
                <span className="text-muted-foreground">Última visita: </span>
                <span className="tabular-nums">
                    {formatarData(cliente.ultimaVisita)}
                </span>
            </span>
            <div className="flex flex-wrap items-center gap-2">
                <span className="text-muted-foreground tabular-nums">
                    {cliente.atendimentos}{' '}
                    {cliente.atendimentos === 1
                        ? 'atendimento'
                        : 'atendimentos'}
                </span>
                {sumido && (
                    <Badge variant="outline">
                        sumido há {cliente.diasSemVisita} dias
                    </Badge>
                )}
            </div>
        </div>
    );
}
