import { UserPlus } from 'lucide-react';
import { formatarTelefone } from '@/lib/formato';
import type { OpcaoDeClienteData } from '@/types';

/** Resultado da busca de cliente no caixa, com a opção de cadastrar o nome digitado. */
export default function ClientesDoCaixa({
    achados,
    termo,
    aoEscolher,
    aoCadastrar,
}: {
    achados: OpcaoDeClienteData[];
    termo: string;
    aoEscolher: (cliente: OpcaoDeClienteData) => void;
    aoCadastrar: (nome: string) => void;
}) {
    const jaExiste = achados.some(
        (c) =>
            c.nome.toLocaleLowerCase('pt-BR') ===
            termo.toLocaleLowerCase('pt-BR'),
    );
    const podeCadastrar = !jaExiste && /\p{L}/u.test(termo);

    return (
        <ul className="divide-y rounded-md border">
            {achados.map((c) => (
                <li key={c.id}>
                    <button
                        type="button"
                        onClick={() => aoEscolher(c)}
                        className="hover:bg-accent flex w-full items-center justify-between gap-3 px-3 py-2.5 text-left text-sm"
                    >
                        <span className="truncate font-medium">{c.nome}</span>
                        {c.telefone !== null && (
                            <span className="text-muted-foreground shrink-0 tabular-nums">
                                {formatarTelefone(c.telefone)}
                            </span>
                        )}
                    </button>
                </li>
            ))}
            {podeCadastrar && (
                <li>
                    <button
                        type="button"
                        onClick={() => aoCadastrar(termo)}
                        className="hover:bg-accent flex w-full items-center gap-2 px-3 py-2.5 text-left text-sm"
                    >
                        <UserPlus className="text-muted-foreground size-4" />
                        Cadastrar{' '}
                        <strong className="truncate">“{termo}”</strong> como
                        cliente novo
                    </button>
                </li>
            )}
            {achados.length === 0 && !podeCadastrar && (
                <li className="text-muted-foreground px-3 py-2 text-sm">
                    Nenhum cliente encontrado. O atendimento fica sem cadastro.
                </li>
            )}
        </ul>
    );
}
