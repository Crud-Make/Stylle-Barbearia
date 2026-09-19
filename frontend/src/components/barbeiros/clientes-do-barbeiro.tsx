import { formatarDiaMes } from '@/lib/datas';
import type { ClienteDoBarbeiroData } from '@/types';

/** Os clientes do barbeiro no mês, em cartões: quem mais voltou vem primeiro. */
export default function ClientesDoBarbeiro({
    clientes,
}: {
    clientes: ClienteDoBarbeiroData[];
}) {
    if (clientes.length === 0) {
        return (
            <div className="text-muted-foreground rounded-xl border border-dashed p-8 text-center text-sm">
                Nenhum cliente cadastrado atendido neste mês. Os cortes entram
                aqui quando são fechados no caixa.
            </div>
        );
    }

    return (
        <ul className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {clientes.map((cliente) => (
                <li
                    key={cliente.id}
                    className="bg-card flex items-center justify-between gap-3 rounded-xl border p-4 shadow-sm"
                >
                    <div className="flex min-w-0 flex-col gap-0.5">
                        <span className="truncate font-medium">
                            {cliente.nome}
                        </span>
                        <span className="text-muted-foreground text-sm">
                            Última vez {formatarDiaMes(cliente.ultimaVisita)}
                        </span>
                    </div>
                    <span className="bg-muted shrink-0 rounded-full px-3 py-1 text-sm font-semibold tabular-nums">
                        ✂️ {cliente.vezes}
                        {cliente.vezes === 1 ? ' vez' : ' vezes'}
                    </span>
                </li>
            ))}
        </ul>
    );
}
