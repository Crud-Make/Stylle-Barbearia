import { UserPlus } from 'lucide-react';
import { formatarTelefone } from '@/lib/formato';
import type { ClienteParaMarcarData } from '@/types';

function detalhe(cliente: ClienteParaMarcarData): string {
    return [
        cliente.telefone ? formatarTelefone(cliente.telefone) : null,
        cliente.aniversario ? `🎂 ${cliente.aniversario.slice(0, 5)}` : null,
        cliente.cidade ? `📍 ${cliente.cidade}` : null,
    ]
        .filter((parte) => parte !== null)
        .join(' · ');
}

/**
 * Resultados da busca de cliente; clicar escolhe. Com algo digitado, a última linha cadastra
 * quem não apareceu como cliente novo.
 */
export default function ClientesAchados({
    clientes,
    termo,
    aoEscolher,
    aoCadastrar,
}: {
    clientes: ClienteParaMarcarData[];
    termo: string;
    aoEscolher: (cliente: ClienteParaMarcarData) => void;
    aoCadastrar: () => void;
}) {
    if (termo.trim() === '') {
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
                            {detalhe(cliente)}
                        </span>
                    </button>
                </li>
            ))}
            <li>
                <button
                    type="button"
                    onClick={aoCadastrar}
                    className="flex w-full items-center gap-2 bg-emerald-50 px-3 py-2 text-left font-medium text-emerald-700 hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-400 dark:hover:bg-emerald-950/70"
                >
                    <UserPlus className="size-4" />
                    Cadastrar “{termo.trim()}” como cliente novo
                </button>
            </li>
        </ul>
    );
}
