import LiberarAcesso from '@/components/cadastros/liberar-acesso';
import RecusarAcesso from '@/components/cadastros/recusar-acesso';
import type { PedidosDeAcessoData } from '@/types';

const quando = new Intl.DateTimeFormat('pt-BR', {
    dateStyle: 'short',
    timeStyle: 'short',
    timeZone: 'America/Sao_Paulo',
});

/** Contas esperando liberação, no topo da Equipe (só o dono vê). Sem pedidos, some. */
export default function PedidosDeAcesso({
    acesso,
}: {
    acesso: PedidosDeAcessoData;
}) {
    const { pedidos, sem_conta: semConta } = acesso;

    if (pedidos.length === 0) {
        return null;
    }

    return (
        <section className="overflow-hidden rounded-xl border border-amber-500/60">
            <h2 className="bg-amber-100 px-4 py-2.5 text-sm font-semibold text-amber-900 dark:bg-amber-950 dark:text-amber-300">
                {pedidos.length === 1
                    ? '1 pessoa esperando liberação'
                    : `${pedidos.length} pessoas esperando liberação`}
            </h2>
            <ul>
                {pedidos.map((pedido) => (
                    <li
                        key={pedido.id}
                        className="flex flex-wrap items-center justify-between gap-3 border-t px-4 py-3"
                    >
                        <div className="min-w-0">
                            <p className="font-medium">{pedido.nome}</p>
                            <p className="text-muted-foreground text-sm break-all">
                                {pedido.email} · cadastrou em{' '}
                                {quando.format(new Date(pedido.criado_em))}
                            </p>
                        </div>
                        <div className="flex gap-2">
                            <RecusarAcesso pedido={pedido} />
                            <LiberarAcesso
                                pedido={pedido}
                                semConta={semConta}
                            />
                        </div>
                    </li>
                ))}
            </ul>
        </section>
    );
}
