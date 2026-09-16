import { formatarTelefone } from '@/lib/formato';
import type { ClienteParaMarcarData } from '@/types';

/** Resultados da busca de cliente; clicar escolhe. */
export default function ClientesAchados({
    clientes,
    aoEscolher,
}: {
    clientes: ClienteParaMarcarData[];
    aoEscolher: (cliente: ClienteParaMarcarData) => void;
}) {
    if (clientes.length === 0) {
        return null;
    }

    return (
        <ul className="divide-y rounded-md border text-sm">
            {clientes.map((cliente) => (
                <li key={cliente.id}>
                    <button
                        type="button"
                        onClick={() => aoEscolher(cliente)}
                        className="hover:bg-accent flex w-full justify-between gap-2 px-3 py-2 text-left"
                    >
                        <span>{cliente.nome}</span>
                        <span className="text-muted-foreground">
                            {cliente.telefone
                                ? formatarTelefone(cliente.telefone)
                                : ''}
                        </span>
                    </button>
                </li>
            ))}
        </ul>
    );
}
